import mysql.connector
import pandas as pd
import numpy as np
from datetime import datetime, timedelta
import json
from sklearn.ensemble import RandomForestRegressor
from sklearn.preprocessing import LabelEncoder
import warnings
warnings.filterwarnings('ignore')

# Configurações do banco de dados
DB_CONFIG = {
    'host': 'localhost',
    'user': 'root',
    'password': '',
    'database': 'crm_desktop'
}

class ChamadosPredictor:
    def __init__(self):
        self.conn = mysql.connector.connect(**DB_CONFIG)
        self.model = RandomForestRegressor(n_estimators=100, random_state=42)
        self.label_encoders = {}
        
    def carregar_dados(self):
        """Carrega dados históricos de chamados"""
        query = """
        SELECT 
            c.id,
            c.criado_em,
            c.cliente_id,
            cl.nome as cliente_nome,
            c.produto_id,
            p.nome as produto_nome,
            c.responsavel_id,
            u.nome as responsavel_nome,
            u.equipe_id,
            e.nome as equipe_nome,
            c.prioridade,
            c.status,
            DAYOFWEEK(c.criado_em) as dia_semana,
            HOUR(c.criado_em) as hora,
            MONTH(c.criado_em) as mes
        FROM chamados c
        LEFT JOIN clientes cl ON c.cliente_id = cl.id
        LEFT JOIN produtos p ON c.produto_id = p.id
        LEFT JOIN usuarios u ON c.responsavel_id = u.id
        LEFT JOIN equipes e ON u.equipe_id = e.id
        ORDER BY c.criado_em
        """
        
        df = pd.read_sql(query, self.conn)
        df['criado_em'] = pd.to_datetime(df['criado_em'])
        return df
    
    def preparar_dados_temporais(self, df):
        """Prepara dados agregados por período"""
        # Agregar por dia
        df_daily = df.groupby(df['criado_em'].dt.date).size().reset_index()
        df_daily.columns = ['data', 'quantidade']
        df_daily['data'] = pd.to_datetime(df_daily['data'])
        
        # Criar features temporais
        df_daily['dia_semana'] = df_daily['data'].dt.dayofweek
        df_daily['mes'] = df_daily['data'].dt.month
        df_daily['dia_mes'] = df_daily['data'].dt.day
        
        # Média móvel
        df_daily['media_movel_7d'] = df_daily['quantidade'].rolling(window=7, min_periods=1).mean()
        df_daily['media_movel_30d'] = df_daily['quantidade'].rolling(window=30, min_periods=1).mean()
        
        return df_daily
    
    def prever_proximos_dias(self, df, dias=30):
        """Prevê quantidade de chamados para os próximos dias"""
        df_daily = self.preparar_dados_temporais(df)
        
        if len(df_daily) < 7:
            return self.gerar_previsao_simples(dias)
        
        # Features e target
        features = ['dia_semana', 'mes', 'dia_mes', 'media_movel_7d', 'media_movel_30d']
        X = df_daily[features].fillna(0)
        y = df_daily['quantidade']
        
        # Treinar modelo
        self.model.fit(X, y)
        
        # Gerar previsões
        ultima_data = df_daily['data'].max()
        previsoes = []
        
        for i in range(1, dias + 1):
            data_futura = ultima_data + timedelta(days=i)
            
            # Criar features para data futura
            nova_linha = {
                'dia_semana': data_futura.dayofweek,
                'mes': data_futura.month,
                'dia_mes': data_futura.day,
                'media_movel_7d': df_daily['media_movel_7d'].iloc[-1],
                'media_movel_30d': df_daily['media_movel_30d'].iloc[-1]
            }
            
            X_novo = pd.DataFrame([nova_linha])
            previsao = max(0, int(self.model.predict(X_novo)[0]))
            
            previsoes.append({
                'data': data_futura.strftime('%Y-%m-%d'),
                'quantidade': previsao
            })
        
        return previsoes
    
    def gerar_previsao_simples(self, dias):
        """Gera previsão simples quando há poucos dados"""
        hoje = datetime.now()
        media = 3  # média padrão
        
        previsoes = []
        for i in range(1, dias + 1):
            data_futura = hoje + timedelta(days=i)
            # Adiciona variação aleatória
            quantidade = max(0, int(media + np.random.randint(-1, 3)))
            
            previsoes.append({
                'data': data_futura.strftime('%Y-%m-%d'),
                'quantidade': quantidade
            })
        
        return previsoes
    
    def prever_por_equipe(self, df, dias=30):
        """Prevê chamados por equipe"""
        if df.empty or df['equipe_nome'].isna().all():
            return {}
        
        previsoes_equipes = {}
        
        for equipe in df['equipe_nome'].dropna().unique():
            df_equipe = df[df['equipe_nome'] == equipe]
            
            if len(df_equipe) < 3:
                # Média simples se houver poucos dados
                media = max(1, int(len(df_equipe) / 30))
                previsoes_equipes[equipe] = [
                    {'data': (datetime.now() + timedelta(days=i)).strftime('%Y-%m-%d'), 
                     'quantidade': media}
                    for i in range(1, dias + 1)
                ]
            else:
                previsoes_equipes[equipe] = self.prever_proximos_dias(df_equipe, dias)
        
        return previsoes_equipes
    
    def prever_por_produto(self, df, dias=30):
        """Prevê chamados por produto"""
        if df.empty or df['produto_nome'].isna().all():
            return {}
        
        previsoes_produtos = {}
        
        for produto in df['produto_nome'].dropna().unique():
            df_produto = df[df['produto_nome'] == produto]
            
            if len(df_produto) < 3:
                media = max(1, int(len(df_produto) / 30))
                previsoes_produtos[produto] = [
                    {'data': (datetime.now() + timedelta(days=i)).strftime('%Y-%m-%d'), 
                     'quantidade': media}
                    for i in range(1, dias + 1)
                ]
            else:
                previsoes_produtos[produto] = self.prever_proximos_dias(df_produto, dias)
        
        return previsoes_produtos
    
    def prever_por_cliente(self, df, dias=30, top_n=10):
        """Prevê chamados por cliente (top N)"""
        if df.empty:
            return {}
        
        # Pegar os top N clientes com mais chamados
        top_clientes = df['cliente_nome'].value_counts().head(top_n).index
        
        previsoes_clientes = {}
        
        for cliente in top_clientes:
            df_cliente = df[df['cliente_nome'] == cliente]
            
            if len(df_cliente) < 3:
                media = max(1, int(len(df_cliente) / 30))
                previsoes_clientes[cliente] = [
                    {'data': (datetime.now() + timedelta(days=i)).strftime('%Y-%m-%d'), 
                     'quantidade': media}
                    for i in range(1, dias + 1)
                ]
            else:
                previsoes_clientes[cliente] = self.prever_proximos_dias(df_cliente, dias)
        
        return previsoes_clientes
    
    def prever_por_responsavel(self, df, dias=30):
        """Prevê chamados por responsável"""
        if df.empty or df['responsavel_nome'].isna().all():
            return {}
        
        previsoes_responsaveis = {}
        
        for responsavel in df['responsavel_nome'].dropna().unique():
            df_resp = df[df['responsavel_nome'] == responsavel]
            
            if len(df_resp) < 3:
                media = max(1, int(len(df_resp) / 30))
                previsoes_responsaveis[responsavel] = [
                    {'data': (datetime.now() + timedelta(days=i)).strftime('%Y-%m-%d'), 
                     'quantidade': media}
                    for i in range(1, dias + 1)
                ]
            else:
                previsoes_responsaveis[responsavel] = self.prever_proximos_dias(df_resp, dias)
        
        return previsoes_responsaveis
    
    def gerar_todas_previsoes(self, dias=30):
        """Gera todas as previsões e retorna em formato JSON"""
        df = self.carregar_dados()
        
        resultado = {
            'geral': self.prever_proximos_dias(df, dias),
            'por_equipe': self.prever_por_equipe(df, dias),
            'por_produto': self.prever_por_produto(df, dias),
            'por_cliente': self.prever_por_cliente(df, dias),
            'por_responsavel': self.prever_por_responsavel(df, dias),
            'data_geracao': datetime.now().strftime('%Y-%m-%d %H:%M:%S')
        }
        
        return json.dumps(resultado, ensure_ascii=False, indent=2)
    
    def __del__(self):
        if hasattr(self, 'conn'):
            self.conn.close()

# Executar previsões
if __name__ == '__main__':
    predictor = ChamadosPredictor()
    resultado = predictor.gerar_todas_previsoes(dias=30)
    print(resultado)