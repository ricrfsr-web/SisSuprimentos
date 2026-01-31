# 📚 MANUAL DO USUÁRIO - SISTEMA DE SUPRIMENTOS

## 🎯 O QUE É O SISTEMA?

Sistema para gerenciar pedidos de compra por **Suprimento de Fundos** (caixa pequeno), seguindo o fluxo completo desde a solicitação até a prestação de contas.

---

## 🔑 CONCEITOS IMPORTANTES

### 📋 **DOD (Documento de Ordem de Despesa)**
É o **pedido de compra** que o demandante cria. Contém:
- **Objeto**: O que vai ser comprado (ex: "Material de escritório")
- **Justificativa**: Por que precisa comprar
- **Itens**: Lista detalhada com descrição, quantidade e valor estimado
- Cada item precisa ser **classificado contabilmente** (código de despesa)

### 💰 **Suprimento**
É o "**caixa pequeno**" que o servidor suprido recebe para fazer compras rápidas. Tem:
- **Valor limite** por natureza de despesa
- **Período de validade** (data início e fim)
- **Saldo disponível** (quanto ainda pode gastar)

### 📊 **Natureza de Despesa**
É o **código contábil** que classifica o tipo de gasto. Exemplo:
- `339030` = Material de Consumo
- `339039` = Outros Serviços de Terceiros

### 🧾 **Prestação de Contas**
Documento final que comprova como o dinheiro foi gasto, gerado automaticamente pelo sistema.

---

## 👥 PERFIS E SUAS FUNÇÕES

### 🟦 **DEMANDANTE** (Quem precisa de algo)
**O que faz:**
1. Cria DODs solicitando compras
2. Aguarda análise do Gestor
3. Se retornado, corrige e reenvia
4. Após receber os itens, **atesta o recebimento**

**Como usar:**
- Menu: **"Criar DOD"**
- Preencher objeto, justificativa e itens
- Clicar em "Enviar para Análise"

---

### 🟨 **GESTOR / DICOM** (Quem analisa pedidos)
**O que faz:**
1. Recebe DODs para análise
2. **Classifica** cada item com código contábil correto
3. Pode aprovar ou retornar ao demandante para correção
4. Gerencia naturezas de despesa e subelementos

**Como usar:**
- Menu: **"Análise → Pedidos"**
- Clicar em "Analisar" no DOD
- Para cada item:
  - Digitar código (ex: 339030) ou usar busca
  - Selecionar subelemento (detalhamento do código)
- Aprovar ou retornar com observação

**⚠️ Importante:** Sem classificação contábil, o DOD não pode prosseguir!

---

### 🟩 **SUPRIDO** (Quem tem o dinheiro e faz as compras)
**O que faz:**
1. **Aceita** DODs analisados (bloqueia saldo do suprimento)
2. Pode retornar ao DICOM se tiver problema
3. Aguarda aprovação do Ordenador
4. **Registra as notas fiscais** após comprar
5. Pode devolver ao Gestor mesmo após aprovação (se necessário)

**Como usar:**
- Menu: **"Aceitar DOD"**
  - Verificar se tem saldo disponível
  - Aceitar (bloqueia o valor) ou retornar
  
- Menu: **"Meus Pedidos → Registrar NF"**
  - Inserir dados da nota fiscal
  - Fornecedor, número NF, data, valores
  - Pode registrar múltiplas NFs para o mesmo item

**🆕 Novo:** Botão "Devolver ao Gestor" permite devolver DOD mesmo após aprovado!

---

### 🟪 **ORDENADOR** (Autoridade que aprova gastos)
**O que faz:**
1. Recebe DODs aceitos pelo suprido
2. Revisa documentação e valores
3. **Aprova** (libera para compra) ou **Rejeita**

**Como usar:**
- Menu: **"Julgar"**
- Revisar detalhes do DOD
- Aprovar ou rejeitar com justificativa

---

### 🟧 **CONFORMIDADE** (Quem gerencia classificações)
**O que faz:**
1. Cadastra e edita **Naturezas de Despesa**
2. Gerencia **Subelementos** (detalhamento das naturezas)
3. Mantém histórico de alterações

**Como usar:**
- Menu: **"Classificações → Naturezas"**
  - Adicionar novos códigos contábeis
  
- Menu: **"Classificações → Subelementos"**
  - Vincular subelementos às naturezas

---

### ⚫ **ADMIN** (Administrador do sistema)
Acesso total ao sistema, gerencia usuários e configurações.

---

## 🔄 FLUXO COMPLETO (Passo a Passo)

```
1. DEMANDANTE → Cria DOD
           ↓
2. GESTOR → Analisa e classifica contabilmente
           ↓
3. SUPRIDO → Aceita e bloqueia saldo
           ↓
4. ORDENADOR → Aprova para compra
           ↓
5. SUPRIDO → Compra e registra nota fiscal
           ↓
6. DEMANDANTE → Atesta recebimento
           ↓
7. SISTEMA → Gera prestação de contas automaticamente
```

### 🔙 **Fluxos de Retorno** (quando algo precisa ser corrigido)

**Gestor → Demandante:**
- DOD mal preenchido ou sem documentação
- Status: `retorno_demandante`

**Suprido → DICOM:**
- Sem saldo disponível ou item não pode ser comprado
- Status: `retorno_dicom`

**Ordenador → Gestor:**
- DOD rejeitado pelo ordenador
- Status: `rejeitado_ordenador`

**Suprido → Gestor (NOVO!):**
- Após aprovação, se suprido encontrar problema
- Botão "Devolver ao Gestor"
- Status: `retorno_dicom`

---

## 📱 NAVEGAÇÃO NO SISTEMA

### Menu Principal (varia por perfil)

**Demandante:**
- Criar DOD
- Meus Pedidos
- Histórico

**Gestor/DICOM:**
- Análise → Pedidos
- Naturezas e Subelementos

**Suprido:**
- Aceitar DOD
- Meus Pedidos
- Suprimentos

**Ordenador:**
- Julgar
- Pedidos Aprovados

**Conformidade:**
- Classificações → Naturezas
- Classificações → Subelementos

---

## 🎨 ENTENDENDO OS STATUS (Cores e Significados)

| Status | Cor | Significado |
|--------|-----|-------------|
| `em_analise` | 🔵 Azul | Aguardando análise do Gestor |
| `aguardando_suprido` | 🟡 Amarelo | Aguardando aceite do Suprido |
| `aguardando_ordenador` | 🔵 Azul | Aguardando aprovação do Ordenador |
| `aprovado_para_compra` | 🟢 Verde | Aprovado, aguardando compra |
| `comprado` | 🟢 Verde | Nota fiscal registrada |
| `finalizado` | 🟢 Verde | Recebimento atestado |
| `retorno_demandante` | 🔴 Vermelho | Devolvido ao demandante |
| `retorno_dicom` | 🔴 Vermelho | Devolvido ao gestor |
| `retorno_suprido` | 🔴 Vermelho | Devolvido ao suprido |
| `rejeitado_ordenador` | 🔴 Vermelho | Rejeitado pelo ordenador |

---

## 💡 DICAS PRÁTICAS

### Para DEMANDANTES:
✅ Seja específico na descrição dos itens
✅ Justifique bem a necessidade
✅ Anexe documentação se possível
✅ Valores devem ser estimativas realistas

### Para GESTORES:
✅ Consulte tabela de naturezas antes de classificar
✅ Use o campo de busca para encontrar códigos
✅ Subelementos detalham melhor a despesa
✅ Observações claras ajudam na correção

### Para SUPRIDOS:
✅ Verifique saldo disponível antes de aceitar
✅ Registre NF assim que comprar
✅ Guarde comprovantes físicos
✅ Use "Devolver ao Gestor" se encontrar problemas após aprovação

### Para ORDENADORES:
✅ Revise valores e justificativas
✅ Confirme disponibilidade orçamentária
✅ Rejeições devem ter justificativa clara

---

## 🔍 FUNCIONALIDADES ÚTEIS

### Botão "Detalhes"
- Ver informações completas do DOD
- Histórico de movimentações
- Logs de atividade
- Retornos anteriores

### Filtros e Busca
- Filtrar por status
- Buscar por demandante
- Ordenar por data ou valor

### Relatórios PDF
- Prestação de contas automática
- DOD completo para impressão
- Notas fiscais vinculadas

---

## 📊 GLOSSÁRIO RÁPIDO

| Termo | Significado |
|-------|-------------|
| **DOD** | Documento de Ordem de Despesa (o pedido) |
| **Suprimento** | Caixa pequeno do servidor |
| **Natureza** | Código contábil (ex: 339030) |
| **Subelemento** | Detalhamento da natureza (últimos 2 dígitos) |
| **NF** | Nota Fiscal |
| **Prestação de Contas** | Documento final comprovando gastos |
| **Bloquear Saldo** | Reservar valor do suprimento para o DOD |
| **Atestar** | Confirmar recebimento dos itens |

---

## 🆘 PROBLEMAS COMUNS

### ❌ "Não consigo criar DOD"
→ Verifique se está logado como **demandante**

### ❌ "Não aparece para análise"
→ DOD precisa ter status `em_analise`

### ❌ "Não consigo classificar item"
→ Digite código completo (6 ou 8 dígitos) ou use busca

### ❌ "Saldo insuficiente"
→ Suprido não tem saldo disponível na natureza necessária

### ❌ "Não consigo devolver DOD"
→ Verifique se está no status correto e tem permissão

### ❌ "Erro ao registrar NF"
→ Verifique se valores somam corretamente e campos obrigatórios estão preenchidos

---

## 📞 SUPORTE

**Dúvidas ou problemas?**
- Email: [SEU-EMAIL]
- Disponibilidade: Segunda a Sexta, 8h às 18h

**Reportar bugs:**
- Descreva o erro detalhadamente
- Informe qual perfil estava usando
- Envie print da tela se possível

---

## 🎓 CENÁRIOS DE TESTE SUGERIDOS

### Cenário 1: Fluxo Completo Simples
1. Login como `demandante@teste.com`
2. Criar DOD com 1-2 itens simples
3. Login como `gestor@teste.com`
4. Analisar e classificar
5. Login como `suprido@teste.com`
6. Aceitar DOD
7. Login como `ordenador@teste.com`
8. Aprovar
9. Login como `suprido@teste.com`
10. Registrar NF
11. Login como `demandante@teste.com`
12. Atestar recebimento

### Cenário 2: Fluxo com Retorno
1. Demandante cria DOD mal preenchido
2. Gestor retorna ao demandante
3. Demandante corrige e reenvia
4. Gestor aprova

### Cenário 3: Nova Funcionalidade - Devolução após Aprovação
1. Suprido com DOD aprovado
2. Clicar "Devolver ao Gestor"
3. Preencher justificativa
4. Verificar que saldo foi desbloqueado
5. Gestor recebe para nova análise

### Cenário 4: Múltiplas Notas Fiscais
1. DOD aprovado com 1 item
2. Suprido registra NF parcial (metade da quantidade)
3. Suprido registra segunda NF (resto da quantidade)
4. Verificar que soma está correta

---

**Versão:** 1.0  
**Data:** 10/12/2025  
**Sistema:** Suprimentos - Ambiente de Testes
