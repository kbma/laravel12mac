// Wait for both DOM and jQuery to be ready
document.addEventListener('DOMContentLoaded', function () {
    if (typeof $ !== 'undefined') {
        console.log('jQuery est prêt !');

        $('.new-item').on('click', function () {

            // Create clone of <div class='your-car'>
            var newel = $('.ligne_commande:last').clone(true);

            // Add after last <div class='your-car'>
            $(newel).insertAfter(".ligne_commande:last");
        });

        $('.txt').on('focus', function () {
            $(this).css('border-color', 'red');
        });

        $('.txt').on('focusout', function () {
            $(this).css('border-color', 'initial');
        });
    } else {
        console.error('jQuery n\'est pas disponible');
    }
});
