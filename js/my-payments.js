/* PulseGym — فواتير Member وإجمالياتها */
(async function load() {
  try {
    const res = await api('api/membership.php?action=mine');
    const pays = res.payments;
    const paid = pays.filter(p => p.status === 'Paid');
    const sum = (kind) => paid.filter(p => p.kind === kind).reduce((a, p) => a + Number(p.amount), 0);

    $('#sumPaid').textContent = money(paid.reduce((a, p) => a + Number(p.amount), 0));
    $('#sumCount').textContent = paid.length + ' paid invoices';
    $('#sumMembership').textContent = money(sum('Membership'));
    $('#sumSessions').textContent = money(sum('Session'));
    $('#sumFailed').textContent = pays.filter(p => p.status === 'Failed').length;

    $('#payBody').innerHTML = pays.length ? pays.map(p => `
      <tr>
        <td class="invoice-no">${esc(p.invoice_no)}</td>
        <td>${esc(EN_STATUS[p.kind] || p.kind)}</td>
        <td class="strong">${money(p.amount)}</td>
        <td>${esc(EN_STATUS[p.method] || p.method)}</td>
        <td>${statusBadge(p.status)}</td>
        <td class="nowrap">${esc(formatDate(p.paid_at))} · ${esc(formatTime(p.paid_at))}</td>
      </tr>`).join('') : emptyRow(6, 'No invoices yet');
  } catch (err) {
    toast(err.message, true);
    $('#payBody').innerHTML = emptyRow(6, err.message);
  }
})();
