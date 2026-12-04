// Gilbert Gridworks scripts, written with jQuery. Runs once the page has loaded.
$(document).ready(function () {

  // 1. Portfolio filter: show only the projects in the clicked category.
  $('.filter').click(function () {
    var category = $(this).data('filter');
    $('.filter').removeClass('active');
    $(this).addClass('active');

    if (category == 'All') {
      $('.work').show();
    } else {
      $('.work').hide();
      $('.work[data-cat="' + category + '"]').show();
    }
  });

  // 2. Tooltips on the Services page (small hint boxes when you hover).
  $('[data-bs-toggle="tooltip"]').each(function () {
    new bootstrap.Tooltip(this);
  });

  // 3. Form check: if a required box is empty, stop the form and show the red message.
  $('form.check').submit(function (event) {
    var allFilled = true;
    $(this).find('[required]').each(function () {
      if ($(this).val().trim() == '') {
        $(this).addClass('is-invalid');
        allFilled = false;
      } else {
        $(this).removeClass('is-invalid');
      }
    });
    if (!allFilled) {
      event.preventDefault();
    }
  });

  // 4. Ask "are you sure?" before deleting something in the admin area.
  $('form.delete').submit(function (event) {
    if (!confirm('Delete this? You cannot undo it.')) {
      event.preventDefault();
    }
  });
});
