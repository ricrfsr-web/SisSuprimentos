let contadorItens = 0;

function gerarCamposPreco(itemIndex, precoIndex) {
    const desabilitado = precoIndex === 0 ? 'disabled' : '';
    return '<div class="row mb-2 preco-row" data-item="' + itemIndex + '" data-preco="' + precoIndex + '">' +
            '<div class="col-md-3">' +
                '<input type="text" name="items[' + itemIndex + '][precos][' + precoIndex + '][cnpj]" class="form-control cnpj-mask" placeholder="CNPJ" data-item="' + itemIndex + '" data-preco="' + precoIndex + '">' +
            '</div>' +
            '<div class="col-md-4">' +
                '<div class="input-group">' +
                    '<input type="text" name="items[' + itemIndex + '][precos][' + precoIndex + '][nome_fornecedor]" class="form-control nome-fornecedor" placeholder="Nome do Fornecedor" id="fornecedor-' + itemIndex + '-' + precoIndex + '">' +
                    '<span class="input-group-text loading-cnpj d-none" id="loading-' + itemIndex + '-' + precoIndex + '">' +
                        '<span class="spinner-border spinner-border-sm" role="status"></span>' +
                    '</span>' +
                '</div>' +
            '</div>' +
            '<div class="col-md-3">' +
                '<input type="number" name="items[' + itemIndex + '][precos][' + precoIndex + '][preco]" class="form-control preco-unitario" step="0.01" placeholder="Preço Unitário" data-item="' + itemIndex + '">' +
            '</div>' +
            '<div class="col-md-2">' +
                '<button type="button" class="btn btn-sm btn-danger w-100" onclick="removerPreco(this, ' + itemIndex + ')" ' + desabilitado + '>' +
                    '<i class="bi bi-trash"></i>' +
                '</button>' +
            '</div>' +
        '</div>';
}

function adicionarItem() {
    const container = document.getElementById('containerItens');
    const itemDiv = document.createElement('div');
    itemDiv.className = 'card card-enhanced mb-3';
    itemDiv.dataset.itemIndex = contadorItens;
    
    const desabilitadoRemover = contadorItens === 0 ? 'disabled' : '';
    
    itemDiv.innerHTML = 
        '<div class="card-header card-header-clean d-flex justify-content-between align-items-center">' +
            '<h6 class="mb-0"><i class="bi bi-box"></i> Item ' + (contadorItens + 1) + '</h6>' +
            '<button type="button" class="btn btn-sm btn-danger" onclick="removerItem(' + contadorItens + ')" ' + desabilitadoRemover + '>' +
                '<i class="bi bi-trash"></i> Remover' +
            '</button>' +
        '</div>' +
        '<div class="card-body">' +
            '<div class="row mb-3">' +
                '<div class="col-md-6">' +
                    '<label class="form-label fw-bold">Descrição do Item</label>' +
                    '<input type="text" name="items[' + contadorItens + '][descricao]" class="form-control" required placeholder="Ex: Notebook Dell Inspiron">' +
                '</div>' +
                '<div class="col-md-3">' +
                    '<label class="form-label fw-bold">Quantidade</label>' +
                    '<input type="number" name="items[' + contadorItens + '][quantidade]" class="form-control item-quantidade" required min="1" value="1" data-item="' + contadorItens + '">' +
                '</div>' +
                '<div class="col-md-3">' +
                    '<label class="form-label fw-bold">Valor Unitário Estimado</label>' +
                    '<input type="number" name="items[' + contadorItens + '][valor_estimado]" class="form-control bg-light" step="0.01" placeholder="0,00" readonly>' +
                '</div>' +
            '</div>' +
            '<hr>' +
            '<h6 class="mb-3"><i class="bi bi-currency-dollar"></i> Pesquisa de Preços (Mínimo 1, Recomendado 3)</h6>' +
            '<div id="precos-container-' + contadorItens + '">' +
                gerarCamposPreco(contadorItens, 0) +
                gerarCamposPreco(contadorItens, 1) +
                gerarCamposPreco(contadorItens, 2) +
            '</div>' +
            '<button type="button" class="btn btn-sm btn-outline-success mb-3" onclick="adicionarPreco(' + contadorItens + ')">' +
                '<i class="bi bi-plus"></i> Adicionar Outro Fornecedor' +
            '</button>' +
            '<div class="card border-warning" id="justificativa-container-' + contadorItens + '" style="display: none;">' +
                '<div class="card-body bg-warning bg-opacity-10">' +
                    '<label class="form-label fw-bold">' +
                        '<i class="bi bi-exclamation-triangle text-warning"></i> Justificativa para pesquisa com menos de 3 preços' +
                    '</label>' +
                    '<textarea name="items[' + contadorItens + '][justificativa_precos]" class="form-control" rows="2" placeholder="Justifique por que não foi possível obter 3 orçamentos"></textarea>' +
                '</div>' +
            '</div>' +
        '</div>';
    
    container.appendChild(itemDiv);
    contadorItens++;
    atualizarEventos();
    verificarJustificativa(contadorItens - 1);
    atualizarPreview();
}

function adicionarPreco(itemIndex) {
    const container = document.getElementById('precos-container-' + itemIndex);
    const precoIndex = container.querySelectorAll('.preco-row').length;
    container.insertAdjacentHTML('beforeend', gerarCamposPreco(itemIndex, precoIndex));
    aplicarMascaraCNPJ();
    atualizarEventos();
    verificarJustificativa(itemIndex);
    atualizarPreview();
}

function removerPreco(btn, itemIndex) {
    btn.closest('.preco-row').remove();
    verificarJustificativa(itemIndex);
    calcularTotal();
}

function removerItem(itemIndex) {
    const item = document.querySelector('[data-item-index="' + itemIndex + '"]');
    if (item) item.remove();
    calcularTotal();
    atualizarPreview();
}

let contadorOrcamentos = 0;
const orcamentosFiles = new DataTransfer();

function adicionarOrcamentoPdf() {
    const fileInput = document.getElementById('orcamento-input');
    const file = fileInput.files[0];
    
    if (!file) {
        alert('Por favor, selecione um arquivo PDF');
        return;
    }
    
    if (!file.type.includes('pdf')) {
        alert('Por favor, selecione apenas arquivos PDF');
        return;
    }
    
    orcamentosFiles.items.add(file);
    
    const lista = document.getElementById('orcamentos-lista');
    const itemId = 'orcamento-' + contadorOrcamentos;
    
    const itemDiv = document.createElement('div');
    itemDiv.className = 'list-group-item d-flex justify-content-between align-items-center';
    itemDiv.id = itemId;
    itemDiv.dataset.fileIndex = orcamentosFiles.files.length - 1;
    
    const leftDiv = document.createElement('div');
    leftDiv.innerHTML = '<i class="bi bi-file-pdf-fill text-danger me-2"></i>' +
                       '<strong>' + file.name + '</strong> ' +
                       '<span class="text-muted">(' + (file.size / 1024).toFixed(2) + ' KB)</span>';
    
    const removeBtn = document.createElement('button');
    removeBtn.type = 'button';
    removeBtn.className = 'btn btn-sm btn-outline-danger';
    removeBtn.innerHTML = '<i class="bi bi-trash"></i>';
    removeBtn.onclick = function() {
        const fileIndex = parseInt(itemDiv.dataset.fileIndex);
        const newDataTransfer = new DataTransfer();
        
        for (let i = 0; i < orcamentosFiles.files.length; i++) {
            if (i !== fileIndex) {
                newDataTransfer.items.add(orcamentosFiles.files[i]);
            }
        }
        
        orcamentosFiles.items.clear();
        for (let i = 0; i < newDataTransfer.files.length; i++) {
            orcamentosFiles.items.add(newDataTransfer.files[i]);
        }
        
        atualizarInputOrcamentos();
        itemDiv.remove();
        
        document.querySelectorAll('#orcamentos-lista .list-group-item').forEach(function(item, idx) {
            item.dataset.fileIndex = idx;
        });
    };
    
    itemDiv.appendChild(leftDiv);
    itemDiv.appendChild(removeBtn);
    lista.appendChild(itemDiv);
    
    atualizarInputOrcamentos();
    fileInput.value = '';
    contadorOrcamentos++;
}

function atualizarInputOrcamentos() {
    let hiddenInput = document.getElementById('orcamentos-hidden-input');
    if (hiddenInput) {
        hiddenInput.remove();
    }
    
    hiddenInput = document.createElement('input');
    hiddenInput.type = 'file';
    hiddenInput.id = 'orcamentos-hidden-input';
    hiddenInput.name = 'orcamentos[]';
    hiddenInput.multiple = true;
    hiddenInput.style.display = 'none';
    hiddenInput.files = orcamentosFiles.files;
    
    document.getElementById('formDod').appendChild(hiddenInput);
}

function atualizarEventos() {
    document.querySelectorAll('.preco-unitario, .item-quantidade').forEach(input => {
        input.removeEventListener('input', calcularTotal);
        input.addEventListener('input', calcularTotal);
    });
    
    document.querySelectorAll('.cnpj-mask, .nome-fornecedor, .preco-unitario').forEach(input => {
        input.removeEventListener('change', atualizarPreview);
        input.addEventListener('change', atualizarPreview);
        input.removeEventListener('blur', atualizarPreview);
        input.addEventListener('blur', atualizarPreview);
    });
    
    aplicarMascaraCNPJ();
}

function aplicarMascaraCNPJ() {
    document.querySelectorAll('.cnpj-mask').forEach(input => {
        input.removeEventListener('input', mascaraCNPJ);
        input.addEventListener('input', mascaraCNPJ);
    });
}

function mascaraCNPJ(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length <= 14) {
        value = value.replace(/^(\d{2})(\d)/, '$1.$2');
        value = value.replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3');
        value = value.replace(/\.(\d{3})(\d)/, '.$1/$2');
        value = value.replace(/(\d{4})(\d)/, '$1-$2');
    }
    e.target.value = value;
    
    const cnpjNumeros = value.replace(/\D/g, '');
    if (cnpjNumeros.length === 14) {
        const itemIndex = e.target.dataset.item;
        const precoIndex = e.target.dataset.preco;
        consultarCNPJ(cnpjNumeros, itemIndex, precoIndex);
    }
}

async function consultarCNPJ(cnpj, itemIndex, precoIndex) {
    const fornecedorInput = document.getElementById('fornecedor-' + itemIndex + '-' + precoIndex);
    const loadingIcon = document.getElementById('loading-' + itemIndex + '-' + precoIndex);
    
    if (!fornecedorInput) return;
    
    if (loadingIcon) loadingIcon.classList.remove('d-none');
    
    try {
        const response = await fetch('https://brasilapi.com.br/api/cnpj/v1/' + cnpj);
        
        if (response.ok) {
            const data = await response.json();
            
            if (data.razao_social) {
                fornecedorInput.value = data.razao_social;
                fornecedorInput.classList.add('is-valid');
                
                setTimeout(function() {
                    fornecedorInput.classList.remove('is-valid');
                }, 2000);
            }
        } else {
            fornecedorInput.classList.add('is-invalid');
            setTimeout(function() {
                fornecedorInput.classList.remove('is-invalid');
            }, 2000);
        }
    } catch (error) {
        console.error('Erro ao consultar CNPJ:', error);
    } finally {
        if (loadingIcon) loadingIcon.classList.add('d-none');
    }
}

function verificarJustificativa(itemIndex) {
    const container = document.getElementById('precos-container-' + itemIndex);
    if (!container) return;
    
    const precosPreenchidos = Array.from(container.querySelectorAll('.preco-row')).filter(function(row) {
        const cnpj = row.querySelector('.cnpj-mask').value.replace(/\D/g, '');
        const nome = row.querySelector('.nome-fornecedor').value.trim();
        const preco = parseFloat(row.querySelector('.preco-unitario').value || 0);
        return cnpj.length === 14 && nome !== '' && preco > 0;
    }).length;
    
    const justificativaCard = document.getElementById('justificativa-container-' + itemIndex);
    if (justificativaCard) {
        if (precosPreenchidos < 3) {
            justificativaCard.style.display = 'block';
        } else {
            justificativaCard.style.display = 'none';
        }
    }
}

function calcularTotal() {
    let total = 0;
    document.querySelectorAll('[data-item-index]').forEach(function(itemDiv) {
        const itemIndex = itemDiv.dataset.itemIndex;
        const quantidade = parseFloat(document.querySelector('input[name="items[' + itemIndex + '][quantidade]"]')?.value || 0);
        
        const precos = itemDiv.querySelectorAll('.preco-unitario[data-item="' + itemIndex + '"]');
        let menorPreco = Infinity;
        
        precos.forEach(function(input) {
            const preco = parseFloat(input.value || 0);
            if (preco > 0 && preco < menorPreco) {
                menorPreco = preco;
            }
        });
        
        if (menorPreco !== Infinity) {
            total += (quantidade * menorPreco);
            const estimadoInput = document.querySelector('input[name="items[' + itemIndex + '][valor_estimado]"]');
            if (estimadoInput) {
                estimadoInput.value = menorPreco.toFixed(2);
            }
        }
    });
    
    document.getElementById('totalItens').textContent = total.toFixed(2).replace('.', ',');
    atualizarPreview();
}

function atualizarPreview() {
    const itens = [];
    const fornecedoresMap = {};
    
    document.querySelectorAll('[data-item-index]').forEach(function(itemDiv) {
        const itemIndex = itemDiv.dataset.itemIndex;
        const descricao = document.querySelector('input[name="items[' + itemIndex + '][descricao]"]')?.value || 'Item ' + (parseInt(itemIndex) + 1);
        const quantidade = parseFloat(document.querySelector('input[name="items[' + itemIndex + '][quantidade]"]')?.value || 0);
        
        const precosData = [];
        const precoRows = itemDiv.querySelectorAll('.preco-row');
        
        precoRows.forEach(function(row) {
            const cnpj = row.querySelector('.cnpj-mask')?.value || '';
            const nome = row.querySelector('.nome-fornecedor')?.value || '';
            const preco = parseFloat(row.querySelector('.preco-unitario')?.value || 0);
            
            if (cnpj.replace(/\D/g, '').length === 14 && nome && preco > 0) {
                precosData.push({
                    cnpj: cnpj,
                    nome: nome,
                    preco: preco
                });
                
                if (!fornecedoresMap[nome]) {
                    fornecedoresMap[nome] = {
                        total: 0,
                        itensVencedores: 0
                    };
                }
            }
        });
        
        if (precosData.length > 0) {
            const menorPreco = Math.min(...precosData.map(p => p.preco));
            const fornecedorVencedor = precosData.find(p => p.preco === menorPreco);
            
            itens.push({
                descricao: descricao,
                quantidade: quantidade,
                precos: precosData,
                menorPreco: menorPreco,
                fornecedorVencedor: fornecedorVencedor.nome
            });
            
            fornecedoresMap[fornecedorVencedor.nome].total += (quantidade * menorPreco);
            fornecedoresMap[fornecedorVencedor.nome].itensVencedores++;
        }
    });
    
    if (itens.length === 0) {
        document.getElementById('preview-analise').style.display = 'none';
        return;
    }
    
    document.getElementById('preview-analise').style.display = 'block';
    
    const totalGlobal = itens.reduce((sum, item) => sum + (item.quantidade * item.menorPreco), 0);
    document.getElementById('preview-menor-preco-global').textContent = 'R$ ' + totalGlobal.toFixed(2).replace('.', ',');
    document.getElementById('preview-total-itens').textContent = itens.length;
    document.getElementById('preview-total-fornecedores').textContent = Object.keys(fornecedoresMap).length;
    
    let tabelaHTML = '<div class="table-responsive"><table class="table table-bordered table-hover">';
    tabelaHTML += '<thead class="table-light"><tr>';
    tabelaHTML += '<th>Item</th><th>Qtd</th><th>Fornecedor</th><th>Preço Unit.</th><th>Total</th>';
    tabelaHTML += '</tr></thead><tbody>';
    
    itens.forEach(function(item) {
        item.precos.forEach(function(preco, idx) {
            const isVencedor = preco.preco === item.menorPreco;
            const rowClass = isVencedor ? 'table-success' : '';
            const badge = isVencedor ? '<span class="badge bg-success ms-2">Menor Preço</span>' : '';
            
            tabelaHTML += '<tr class="' + rowClass + '">';
            if (idx === 0) {
                tabelaHTML += '<td rowspan="' + item.precos.length + '"><strong>' + item.descricao + '</strong></td>';
                tabelaHTML += '<td rowspan="' + item.precos.length + '">' + item.quantidade + '</td>';
            }
            tabelaHTML += '<td>' + preco.nome + badge + '</td>';
            tabelaHTML += '<td>R$ ' + preco.preco.toFixed(2).replace('.', ',') + '</td>';
            tabelaHTML += '<td>R$ ' + (item.quantidade * preco.preco).toFixed(2).replace('.', ',') + '</td>';
            tabelaHTML += '</tr>';
        });
    });
    
    tabelaHTML += '</tbody></table></div>';
    document.getElementById('preview-tabela-comparativa').innerHTML = tabelaHTML;
    
    let fornecedoresHTML = '<div class="table-responsive"><table class="table table-sm table-striped">';
    fornecedoresHTML += '<thead><tr><th>Fornecedor</th><th>Total</th><th>Itens Vencedores</th></tr></thead><tbody>';
    
    Object.entries(fornecedoresMap).sort((a, b) => b[1].total - a[1].total).forEach(function([nome, dados]) {
        fornecedoresHTML += '<tr>';
        fornecedoresHTML += '<td><strong>' + nome + '</strong></td>';
        fornecedoresHTML += '<td>R$ ' + dados.total.toFixed(2).replace('.', ',') + '</td>';
        fornecedoresHTML += '<td><span class="badge bg-primary">' + dados.itensVencedores + '</span></td>';
        fornecedoresHTML += '</tr>';
    });
    
    fornecedoresHTML += '</tbody></table></div>';
    document.getElementById('preview-analise-fornecedores').innerHTML = fornecedoresHTML;
}

document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM carregado, adicionando primeiro item...');
    adicionarItem();
    console.log('Primeiro item adicionado');
});
