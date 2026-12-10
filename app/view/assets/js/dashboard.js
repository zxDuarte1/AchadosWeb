const dialogo = document.getElementById('analise-solicitacao');

document.getElementById('lista-solicitacoes')?.addEventListener('click', (e) => {
    const btn = e.target.closest('.btn-analisar');
    if (!btn) return;

    const d = btn.dataset;
    document.getElementById('analise-id').value = d.id;
    document.getElementById('analise-objeto').textContent = d.objeto;
    document.getElementById('analise-solicitante').textContent = d.solicitante;
    document.getElementById('analise-vinculo').textContent = d.vinculo;
    document.getElementById('analise-contato').textContent = d.contato;
    document.getElementById('analise-status').textContent = d.status;
    document.getElementById('analise-justificativa').textContent = d.justificativa;

    dialogo.showModal();
});