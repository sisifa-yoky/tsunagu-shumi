document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.delete-form').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!confirm('この投稿を削除しますか？')) event.preventDefault();
    });
  });

  // Keep the account menu closed until the visitor opens it.
  document.querySelectorAll('.account-menu').forEach(function (menu) {
    menu.removeAttribute('open');
    document.addEventListener('click', function (event) {
      if (!menu.contains(event.target)) menu.removeAttribute('open');
    });
    menu.addEventListener('click', function (event) {
      if (event.target.closest('a')) menu.removeAttribute('open');
    });
  });
});
