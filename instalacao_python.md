Guia de Instalação - Python e Machine Learning
📦 Instalação do Python
Windows

    Baixe o Python em: https://www.python.org/downloads/
    Execute o instalador
    IMPORTANTE: Marque "Add Python to PATH"
    Clique em "Install Now"
    Verifique a instalação:

cmd

python --version

Linux (Ubuntu/Debian)
bash

sudo apt update
sudo apt install python3 python3-pip
python3 --version

macOS
bash

# Usando Homebrew
brew install python3
python3 --version

📚 Instalação das Dependências
Método 1: Usando requirements.txt (Recomendado)
bash

# Navegue até a pasta ml/
cd /caminho/para/crm/ml/

# Instale as dependências
pip install -r requirements.txt

# Ou no Linux/macOS:
pip3 install -r requirements.txt

Método 2: Instalação Manual
bash

pip install mysql-connector-python==8.0.33
pip install pandas==1.5.3
pip install numpy==1.24.3
pip install scikit-learn==1.2.2

🔧 Configuração
1. Configurar Credenciais do Banco

Edite o arquivo ml/predictor.py e ajuste as credenciais:
python

DB_CONFIG = {
    'host': 'localhost',
    'user': 'root',
    'password': 'sua_senha',
    'database': 'crm_system'
}

2. Testar o Script

Execute manualmente para verificar se está funcionando:
bash

cd ml/
python predictor.py

# Ou
python3 predictor.py

Você deve ver um JSON com as previsões.
3. Configurar o PHP

Edite ml/api.php e ajuste o caminho do Python:
php

// Para Windows (geralmente):
$pythonPath = 'python';

// Para Linux/macOS:
$pythonPath = 'python3';

// Ou caminho completo:
$pythonPath = 'C:\\Python39\\python.exe'; // Windows
$pythonPath = '/usr/bin/python3';         // Linux

✅ Verificação
Teste Manual do Script
bash

cd ml/
python predictor.py

Resultado esperado:
json

{
  "geral": [...],
  "por_equipe": {...},
  "por_produto": {...},
  ...
}

Teste via PHP

Acesse no navegador:

http://localhost/crm/ml/api.php

Você deve ver o JSON das previsões.
Teste na Interface

    Faça login como administrador
    Acesse "Previsões ML"
    Clique em "Atualizar Previsões"
    Os gráficos devem aparecer

🐛 Solução de Problemas
Erro: "python não é reconhecido"

Windows:

    Reinstale o Python marcando "Add to PATH"
    Ou adicione manualmente ao PATH:
        Pesquise "Variáveis de Ambiente"
        Edite a variável PATH
        Adicione: C:\Python39 e C:\Python39\Scripts

Linux/macOS:
bash

# Crie um alias
alias python=python3

Erro: "Module not found"
bash

# Reinstale as dependências
pip install --upgrade -r requirements.txt

Erro: "Access denied" no MySQL

Verifique as credenciais em ml/predictor.py:
python

DB_CONFIG = {
    'host': 'localhost',
    'user': 'root',          # Seu usuário
    'password': 'suasenha',  # Sua senha
    'database': 'crm_system'
}

Erro: "Permission denied"

Linux/macOS:
bash

chmod +x ml/predictor.py

Script não executa via PHP

    Verifique se shell_exec está habilitado no PHP:

php

<?php
phpinfo();
// Procure por "disable_functions"
// shell_exec NÃO deve estar na lista

    Se estiver desabilitado, edite php.ini:

ini

; Remova shell_exec da lista
disable_functions = ...

    Reinicie o Apache/Nginx

Sem dados para gerar previsões

O sistema precisa de pelo menos 3 chamados para gerar previsões confiáveis:

    Acesse "Chamados"
    Crie alguns chamados de teste
    Tente gerar as previsões novamente

🚀 Otimizações
Cache de Previsões

Para melhorar a performance, considere cachear as previsões:
php

// Em ml/api.php
$cacheFile = 'cache_previsoes.json';
$cacheTime = 3600; // 1 hora

if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $cacheTime) {
    echo file_get_contents($cacheFile);
    exit;
}

// Gerar novas previsões...
file_put_contents($cacheFile, $output);

Executar em Background

Para sistemas com muitos dados:
php

// Executar de forma assíncrona
$command = "python predictor.py > output.json 2>&1 &";
shell_exec($command);

📊 Melhorando as Previsões
Mais Dados = Melhores Previsões

    Mínimo: 3 chamados
    Recomendado: 30+ chamados
    Ideal: 100+ chamados com pelo menos 1 mês de histórico

Ajustar o Modelo

Edite predictor.py para ajustar parâmetros:
python

# Mudar o número de dias de previsão
resultado = predictor.gerar_todas_previsoes(dias=60)  # 60 dias

# Ajustar o modelo
self.model = RandomForestRegressor(
    n_estimators=200,  # Mais árvores
    max_depth=10,      # Profundidade
    random_state=42
)

🆘 Suporte

Se ainda tiver problemas:

    Verifique os logs do PHP: /var/log/apache2/error.log
    Execute o script Python manualmente e veja os erros
    Verifique se todas as dependências estão instaladas:

bash

pip list | grep -E "mysql-connector|pandas|numpy|scikit"

Pronto! Seu sistema de ML está configurado! 🎉

## Comandos executados (procedimento realizado nesta máquina)

Os passos abaixo foram executados para criar um ambiente isolado em Python 3.10 e instalar as dependências exatas usadas pelo projeto.

```bash
# 1) Adicionar PPA deadsnakes (fornece Python 3.10 em algumas distribuições)
sudo apt update
sudo apt install -y software-properties-common
sudo add-apt-repository -y ppa:deadsnakes/ppa
sudo apt update

# 2) Instalar Python 3.10, venv e dependências de build
sudo apt install -y python3.10 python3.10-venv python3.10-dev build-essential libatlas-base-dev gfortran

# 3) Criar ambiente virtual com Python 3.10
python3.10 -m venv venv_py310
source venv_py310/bin/activate

# 4) Atualizar pip/setuptools/wheel e instalar bibliotecas
python -m pip install --upgrade pip setuptools wheel
pip install mysql-connector-python==8.0.33 numpy==1.24.3 pandas==1.5.3 scikit-learn==1.2.2

# Para ativar o ambiente no futuro:
source venv_py310/bin/activate
```

Observação: em sistemas onde a instalação de pacotes nativos falhe (erros de compilação), usar Conda/Miniconda é uma alternativa recomendada porque fornece binários prontos e evita problemas de build.

## Arquivo de requisitos

Foi gerado um `requirements.txt` a partir do ambiente virtual usado aqui. Ele está disponível em:

```
/opt/lampp/htdocs/crm/ml/requirements.txt
```

Para instalar as dependências listadas nesse arquivo em um ambiente (venv) novo ou existente:

```bash
# (opcional) criar e ativar venv com Python 3.10
python3.10 -m venv ../venv_py310
source ../venv_py310/bin/activate

# instalar dependências a partir do requirements.txt
cd /opt/lampp/htdocs/crm/ml
pip install -r requirements.txt
```

Se o seu ambiente de produção (ex.: PHP via LAMPP) executar o script Python, recomendo configurar `ml/api.php` para chamar o Python do `venv_py310` (ex.: `/opt/lampp/htdocs/crm/venv_py310/bin/python`) para garantir que as mesmas dependências sejam usadas.


