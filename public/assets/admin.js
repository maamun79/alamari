(function () {
  // Confirm before deleting
  document.querySelectorAll('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) { if (!confirm(f.dataset.confirm)) e.preventDefault(); });
  });
  // Preview a chosen image before saving
  document.querySelectorAll('input[data-image]').forEach(function (inp) {
    inp.addEventListener('change', function () {
      var img = inp.closest('.img').querySelector('[data-preview]');
      if (inp.files && inp.files[0]) { img.src = URL.createObjectURL(inp.files[0]); img.hidden = false; }
    });
  });
  // Manpower roles: add / remove rows
  document.querySelectorAll('[data-roles]').forEach(function (t) {
    var body = t.querySelector('tbody'), n = body.rows.length + 1000;
    function row() {
      var tr = document.createElement('tr'); n++;
      tr.innerHTML = '<td><input name="roles[' + n + '][name]" maxlength="160"></td><td><input name="roles[' + n + '][qualifier]" maxlength="80"></td><td><button type="button" class="b b--s" data-remove aria-label="Remove role">Remove</button></td>';
      body.appendChild(tr); tr.querySelector('input').focus();
    }
    t.parentElement.querySelector('[data-add-role]').addEventListener('click', row);
    body.addEventListener('click', function (e) { var b = e.target.closest('[data-remove]'); if (b) b.closest('tr').remove(); });
    if (!body.rows.length) row();
  });
})();
