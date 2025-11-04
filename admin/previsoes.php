<?php
require_once '../config/database.php';
requireAdmin();

$pageTitle = 'Previsões - Machine Learning - ' . SITE_NAME;

include '../includes/header.php';
?>

<div class="page-header">
    <div>
        <h2>Previsões de Chamados</h2>
        <p style="color: var(--text-secondary);">Análise preditiva usando Machine Learning</p>
    </div>
    <button class="btn btn-primary" onclick="atualizarPrevisoes()">
        🔄 Atualizar Previsões
    </button>
</div>

<div id="loading" style="display: none; text-align: center; padding: 3rem;">
    <div style="display: inline-block; width: 50px; height: 50px; border: 5px solid var(--border); border-radius: 50%; border-top-color: var(--primary); animation: spin 1s linear infinite;"></div>
    <p style="margin-top: 1rem; color: var(--text-secondary);">Gerando previsões...</p>
</div>

<div id="error-message" style="display: none;" class="alert alert-danger"></div>

<div id="charts-container" style="display: none;">
    <div class="charts-grid">
        <!-- Gráfico Geral -->
        <div class="chart-card">
            <h3>📊 Previsão Geral de Chamados</h3>
            <div class="chart-container">
                <canvas id="chartGeral"></canvas>
            </div>
        </div>
        
        <!-- Gráfico por Equipe -->
        <div class="chart-card">
            <h3>👥 Previsão por Equipe</h3>
            <div class="chart-container">
                <canvas id="chartEquipe"></canvas>
            </div>
        </div>
        
        <!-- Gráfico por Produto -->
        <div class="chart-card">
            <h3>📦 Previsão por Produto</h3>
            <div class="chart-container">
                <canvas id="chartProduto"></canvas>
            </div>
        </div>
        
        <!-- Gráfico por Cliente -->
        <div class="chart-card">
            <h3>🏢 Previsão por Cliente (Top 10)</h3>
            <div class="chart-container">
                <canvas id="chartCliente"></canvas>
            </div>
        </div>
        
        <!-- Gráfico por Responsável -->
        <div class="chart-card">
            <h3>👤 Previsão por Responsável</h3>
            <div class="chart-container">
                <canvas id="chartResponsavel"></canvas>
            </div>
        </div>
    </div>
    
    <div class="card">
        <h3>ℹ️ Informações sobre as Previsões</h3>
        <p style="color: var(--text-secondary); margin-top: 1rem;">
            As previsões são geradas usando algoritmo de Machine Learning (Random Forest) 
            que analisa o histórico de chamados, considerando padrões temporais, 
            sazonalidade e tendências. Os gráficos mostram a previsão para os próximos 30 dias.
        </p>
        <p style="color: var(--text-secondary); margin-top: 0.5rem;">
            <strong>Última atualização:</strong> <span id="dataGeracao">-</span>
        </p>
    </div>
</div>

<style>
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script src="../js/script.js"></script>
<script>
let charts = {};

// Carregar previsões ao carregar a página
document.addEventListener('DOMContentLoaded', function() {
    atualizarPrevisoes();
});

async function atualizarPrevisoes() {
    const loading = document.getElementById('loading');
    const errorMsg = document.getElementById('error-message');
    const container = document.getElementById('charts-container');
    
    // Verificar se os elementos existem
    if (!loading || !errorMsg || !container) {
        console.error('Elementos não encontrados');
        return;
    }
    
    loading.style.display = 'block';
    errorMsg.style.display = 'none';
    container.style.display = 'none';
    
    try {
        const response = await fetch('../ml/api.php');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.error) {
            throw new Error(data.error);
        }
        
        // Verificar se há dados
        if (!data.geral || data.geral.length === 0) {
            throw new Error('Não há dados suficientes para gerar previsões. Cadastre pelo menos 3 chamados.');
        }
        
        // Atualizar data de geração
        const dataGeracaoElement = document.getElementById('dataGeracao');
        if (dataGeracaoElement) {
            dataGeracaoElement.textContent = new Date(data.data_geracao).toLocaleString('pt-BR');
        }
        
        // Criar gráficos
        criarGraficoGeral(data.geral);
        criarGraficoEquipe(data.por_equipe);
        criarGraficoProduto(data.por_produto);
        criarGraficoCliente(data.por_cliente);
        criarGraficoResponsavel(data.por_responsavel);
        
        loading.style.display = 'none';
        container.style.display = 'block';
        
    } catch (error) {
        console.error('Erro completo:', error);
        loading.style.display = 'none';
        errorMsg.textContent = 'Erro ao gerar previsões: ' + error.message;
        errorMsg.style.display = 'block';
    }
}

function criarGraficoGeral(dados) {
    const ctx = document.getElementById('chartGeral').getContext('2d');
    
    if (charts.geral) charts.geral.destroy();
    
    charts.geral = new Chart(ctx, {
        type: 'line',
        data: {
            labels: dados.map(d => formatarData(d.data)),
            datasets: [{
                label: 'Chamados Previstos',
                data: dados.map(d => d.quantidade),
                borderColor: 'rgb(37, 99, 235)',
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: getChartOptions('Quantidade de Chamados')
    });
}

function criarGraficoEquipe(dados) {
    const ctx = document.getElementById('chartEquipe');
    if (!ctx) return;
    
    if (charts.equipe) charts.equipe.destroy();
    
    // Verificar se há dados
    if (!dados || Object.keys(dados).length === 0) {
        ctx.getContext('2d').clearRect(0, 0, ctx.width, ctx.height);
        const context = ctx.getContext('2d');
        context.font = '14px Arial';
        context.fillStyle = getComputedStyle(document.documentElement).getPropertyValue('--text-secondary');
        context.textAlign = 'center';
        context.fillText('Sem dados de equipes', ctx.width / 2, ctx.height / 2);
        return;
    }
    
    const datasets = Object.keys(dados).map((equipe, index) => ({
        label: equipe,
        data: dados[equipe].map(d => d.quantidade),
        borderColor: getCor(index),
        backgroundColor: getCorTransparente(index),
        borderWidth: 2,
        fill: false,
        tension: 0.4
    }));
    
    const labels = dados[Object.keys(dados)[0]]?.map(d => formatarData(d.data)) || [];
    
    charts.equipe = new Chart(ctx, {
        type: 'line',
        data: { labels, datasets },
        options: getChartOptions('Chamados por Equipe')
    });
}

function criarGraficoProduto(dados) {
    const ctx = document.getElementById('chartProduto');
    if (!ctx) return;
    
    if (charts.produto) charts.produto.destroy();
    
    // Verificar se há dados
    if (!dados || Object.keys(dados).length === 0) {
        const context = ctx.getContext('2d');
        context.clearRect(0, 0, ctx.width, ctx.height);
        context.font = '14px Arial';
        context.fillStyle = getComputedStyle(document.documentElement).getPropertyValue('--text-secondary');
        context.textAlign = 'center';
        context.fillText('Sem dados de produtos', ctx.width / 2, ctx.height / 2);
        return;
    }
    
    // Calcular total por produto
    const totais = {};
    Object.keys(dados).forEach(produto => {
        totais[produto] = dados[produto].reduce((sum, d) => sum + d.quantidade, 0);
    });
    
    charts.produto = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: Object.keys(totais),
            datasets: [{
                label: 'Total de Chamados Previstos (30 dias)',
                data: Object.values(totais),
                backgroundColor: [
                    'rgba(37, 99, 235, 0.7)',
                    'rgba(22, 163, 74, 0.7)',
                    'rgba(234, 88, 12, 0.7)',
                    'rgba(220, 38, 38, 0.7)',
                    'rgba(8, 145, 178, 0.7)'
                ],
                borderColor: [
                    'rgb(37, 99, 235)',
                    'rgb(22, 163, 74)',
                    'rgb(234, 88, 12)',
                    'rgb(220, 38, 38)',
                    'rgb(8, 145, 178)'
                ],
                borderWidth: 2
            }]
        },
        options: getChartOptions('Total de Chamados')
    });
}

function criarGraficoCliente(dados) {
    const ctx = document.getElementById('chartCliente');
    if (!ctx) return;
    
    if (charts.cliente) charts.cliente.destroy();
    
    // Verificar se há dados
    if (!dados || Object.keys(dados).length === 0) {
        const context = ctx.getContext('2d');
        context.clearRect(0, 0, ctx.width, ctx.height);
        context.font = '14px Arial';
        context.fillStyle = getComputedStyle(document.documentElement).getPropertyValue('--text-secondary');
        context.textAlign = 'center';
        context.fillText('Sem dados de clientes', ctx.width / 2, ctx.height / 2);
        return;
    }
    
    // Calcular total por cliente
    const totais = {};
    Object.keys(dados).forEach(cliente => {
        totais[cliente] = dados[cliente].reduce((sum, d) => sum + d.quantidade, 0);
    });
    
    // Ordenar e pegar top 10
    const sorted = Object.entries(totais).sort((a, b) => b[1] - a[1]).slice(0, 10);
    
    charts.cliente = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: sorted.map(([cliente]) => cliente),
            datasets: [{
                label: 'Total de Chamados Previstos (30 dias)',
                data: sorted.map(([, total]) => total),
                backgroundColor: 'rgba(37, 99, 235, 0.7)',
                borderColor: 'rgb(37, 99, 235)',
                borderWidth: 2
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: getComputedStyle(document.documentElement)
                            .getPropertyValue('--text-primary')
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        color: getComputedStyle(document.documentElement)
                            .getPropertyValue('--text-secondary'),
                        precision: 0
                    },
                    grid: {
                        color: getComputedStyle(document.documentElement)
                            .getPropertyValue('--border')
                    },
                    title: {
                        display: true,
                        text: 'Total de Chamados',
                        color: getComputedStyle(document.documentElement)
                            .getPropertyValue('--text-primary')
                    }
                },
                y: {
                    ticks: {
                        color: getComputedStyle(document.documentElement)
                            .getPropertyValue('--text-secondary')
                    },
                    grid: {
                        color: getComputedStyle(document.documentElement)
                            .getPropertyValue('--border')
                    }
                }
            }
        }
    });
}

function criarGraficoResponsavel(dados) {
    const ctx = document.getElementById('chartResponsavel');
    if (!ctx) return;
    
    if (charts.responsavel) charts.responsavel.destroy();
    
    // Verificar se há dados
    if (!dados || Object.keys(dados).length === 0) {
        const context = ctx.getContext('2d');
        context.clearRect(0, 0, ctx.width, ctx.height);
        context.font = '14px Arial';
        context.fillStyle = getComputedStyle(document.documentElement).getPropertyValue('--text-secondary');
        context.textAlign = 'center';
        context.fillText('Sem dados de responsáveis', ctx.width / 2, ctx.height / 2);
        return;
    }
    
    // Calcular total por responsável
    const totais = {};
    Object.keys(dados).forEach(resp => {
        totais[resp] = dados[resp].reduce((sum, d) => sum + d.quantidade, 0);
    });
    
    charts.responsavel = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: Object.keys(totais),
            datasets: [{
                label: 'Distribuição de Chamados',
                data: Object.values(totais),
                backgroundColor: [
                    'rgba(37, 99, 235, 0.7)',
                    'rgba(22, 163, 74, 0.7)',
                    'rgba(234, 88, 12, 0.7)',
                    'rgba(220, 38, 38, 0.7)',
                    'rgba(8, 145, 178, 0.7)',
                    'rgba(168, 85, 247, 0.7)',
                    'rgba(236, 72, 153, 0.7)'
                ],
                borderColor: 'var(--bg-card)',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: getComputedStyle(document.documentElement)
                            .getPropertyValue('--text-primary'),
                        padding: 15
                    }
                }
            }
        }
    });
}

function getChartOptions(yAxisLabel) {
    return {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                labels: {
                    color: getComputedStyle(document.documentElement)
                        .getPropertyValue('--text-primary')
                }
            }
        },
        scales: {
            x: {
                ticks: {
                    color: getComputedStyle(document.documentElement)
                        .getPropertyValue('--text-secondary')
                },
                grid: {
                    color: getComputedStyle(document.documentElement)
                        .getPropertyValue('--border')
                }
            },
            y: {
                beginAtZero: true,
                ticks: {
                    color: getComputedStyle(document.documentElement)
                        .getPropertyValue('--text-secondary'),
                    precision: 0
                },
                grid: {
                    color: getComputedStyle(document.documentElement)
                        .getPropertyValue('--border')
                },
                title: {
                    display: true,
                    text: yAxisLabel,
                    color: getComputedStyle(document.documentElement)
                        .getPropertyValue('--text-primary')
                }
            }
        }
    };
}

function getCor(index) {
    const cores = [
        'rgb(37, 99, 235)',
        'rgb(22, 163, 74)',
        'rgb(234, 88, 12)',
        'rgb(220, 38, 38)',
        'rgb(8, 145, 178)',
        'rgb(168, 85, 247)',
        'rgb(236, 72, 153)'
    ];
    return cores[index % cores.length];
}

function getCorTransparente(index) {
    const cores = [
        'rgba(37, 99, 235, 0.1)',
        'rgba(22, 163, 74, 0.1)',
        'rgba(234, 88, 12, 0.1)',
        'rgba(220, 38, 38, 0.1)',
        'rgba(8, 145, 178, 0.1)',
        'rgba(168, 85, 247, 0.1)',
        'rgba(236, 72, 153, 0.1)'
    ];
    return cores[index % cores.length];
}

function formatarData(dataStr) {
    const data = new Date(dataStr);
    return data.toLocaleDateString('pt-BR', { day: '2-digit', month: '2-digit' });
}
</script>

<?php include '../includes/footer.php'; ?>