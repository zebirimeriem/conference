$(document).ready(function () {

    // FAQ accordion: click a question to open or close its answer
    $('.faq-question').on('click', function () {
        $(this).next('.faq-answer').slideToggle(200);
        $(this).toggleClass('open');
    });

});