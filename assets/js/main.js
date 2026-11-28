$(document).ready(function () {

    // FAQ accordion: click a question to open or close its answer
    $('.faq-question').on('click', function () {
        $(this).next('.faq-answer').slideToggle(200);
        $(this).toggleClass('open');
    });

    // Countdown to the start of the conference
    var $countdown = $('#countdown');

    if ($countdown.length > 0) {
        var target = new Date($countdown.data('start')).getTime();

        function updateCountdown() {
            var diff = target - Date.now();

            if (diff <= 0) {
                $countdown.text('The conference has started!');
                return;
            }

            var seconds = Math.floor(diff / 1000);
            var days    = Math.floor(seconds / 86400);
            var hours   = Math.floor((seconds % 86400) / 3600);
            var minutes = Math.floor((seconds % 3600) / 60);
            var secs    = seconds % 60;

            $('#cd-days').text(days);
            $('#cd-hours').text(hours);
            $('#cd-minutes').text(minutes);
            $('#cd-seconds').text(secs);
        }

        updateCountdown();
        setInterval(updateCountdown, 1000);
    }

});