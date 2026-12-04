$(document).ready(function () {
        // Mobile menu button
    $('.nav-toggle').on('click', function () {
        var open = $('.site-nav').toggleClass('open').hasClass('open');
        $(this).attr('aria-expanded', open);
    });

    // FAQ accordion: click a question to open or close its answer
    $('.faq-question').on('click', function () {
        $(this).next('.faq-answer').slideToggle(200);
        $(this).toggleClass('open');
    });

    


         // ---------- Pixel numbers: the big number is drawn with squares ----------
    var DIGITS = {
        '0': ['.###.', '#...#', '#..##', '#.#.#', '##..#', '#...#', '.###.'],
        '1': ['..#..', '.##..', '..#..', '..#..', '..#..', '..#..', '.###.'],
        '2': ['.###.', '#...#', '....#', '...#.', '..#..', '.#...', '#####'],
        '3': ['.###.', '#...#', '....#', '..##.', '....#', '#...#', '.###.'],
        '4': ['...#.', '..##.', '.#.#.', '#..#.', '#####', '...#.', '...#.'],
        '5': ['#####', '#....', '####.', '....#', '....#', '#...#', '.###.'],
        '6': ['..##.', '.#...', '#....', '####.', '#...#', '#...#', '.###.'],
        '7': ['#####', '....#', '...#.', '..#..', '.#...', '.#...', '.#...'],
        '8': ['.###.', '#...#', '#...#', '.###.', '#...#', '#...#', '.###.'],
        '9': ['.###.', '#...#', '#...#', '.####', '....#', '...#.', '.##..']
    };

    function pixelNumber(value) {
        var chars = String(value).split('');
        var cells = [];

        // every square of the 5x7 font becomes 2x2 small squares: bolder strokes
        $.each(chars, function (i, ch) {
            var rows = DIGITS[ch] || DIGITS['0'];
            for (var y = 0; y < 7; y++) {
                for (var x = 0; x < 5; x++) {
                    if (rows[y].charAt(x) !== '#') { continue; }
                    for (var sx = 0; sx < 2; sx++) {
                        for (var sy = 0; sy < 2; sy++) {
                            cells.push([(i * 6 + x) * 2 + sx, y * 2 + sy]);
                        }
                    }
                }
            }
        });

        var cols = chars.length * 12 - 2;

        // one layer = the same squares drawn with an offset and a size change
        function layer(dx, dy, grow, color) {
            var out = '<g fill="' + color + '">';
            $.each(cells, function (i, c) {
                out += '<rect x="' + (c[0] + dx - grow) + '" y="' + (c[1] + dy - grow) +
                       '" width="' + (1 + 2 * grow) + '" height="' + (1 + 2 * grow) + '"/>';
            });
            return out + '</g>';
        }

        return '<svg viewBox="-0.6 -0.6 ' + (cols + 2.6) + ' 16.8" shape-rendering="crispEdges">' +
                layer(1.5, 1.5, 0.3, '#2A1B1B') +    // shadow outline
                layer(1.5, 1.5, 0.02, '#FF6D24') +   // shadow color
                layer(0, 0, 0.3, '#2A1B1B') +        // digit outline
                layer(0, 0, 0.02, '#F6F3EE') +       // digit color
                
               '</svg>';
    }

    // Countdown to the start of the conference
    var $countdown = $('#countdown');

    if ($countdown.length > 0) {
        var target   = new Date($countdown.data('start')).getTime();
        var lastDays = -1;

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

            // redraw the big number only when the day count changes
            if (days !== lastDays) {
                $('#cd-days').html(pixelNumber(days)).attr('aria-label', days + ' days left');
                lastDays = days;
            }

            $('#cd-hours').text(hours);
            $('#cd-minutes').text(minutes);
            $('#cd-seconds').text(secs);
        }

        updateCountdown();
        setInterval(updateCountdown, 1000);
    }

    // Gallery strip: moves sideways, slows down when the mouse is over it
    var $marquee = $('.marquee');
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if ($marquee.length > 0 && !reduceMotion) {
        var $track      = $marquee.find('.marquee-track');
        var $items      = $track.children();
        var normalSpeed = 70;   // pixels per second
        var slowSpeed   = 15;
        var speed       = normalSpeed;
        var targetSpeed = normalSpeed;
        var position    = 0;
        var lastTime    = null;

        // the photos are in the track twice: this is the width of ONE set
        var half = $items.eq($items.length / 2)[0].offsetLeft - $items.eq(0)[0].offsetLeft;

        $marquee.on('mouseenter', function () { targetSpeed = slowSpeed; });
        $marquee.on('mouseleave', function () { targetSpeed = normalSpeed; });

        function moveMarquee(time) {
            if (lastTime === null) { lastTime = time; }
            var delta = (time - lastTime) / 1000;
            lastTime = time;

            // ease toward the target speed instead of changing it suddenly
            speed += (targetSpeed - speed) * Math.min(delta * 5, 1);

            position -= speed * delta;
            if (position <= -half) { position += half; }

            $track.css('transform', 'translateX(' + position + 'px)');
            requestAnimationFrame(moveMarquee);
        }

        requestAnimationFrame(moveMarquee);
    } else if ($marquee.length > 0) {
        $marquee.css('overflow-x', 'auto');   // no animation: let the visitor scroll
    }

    // Registration form
    var $form = $('#register-form');

    if ($form.length > 0) {

        var $category  = $('#category');
        var $certGroup = $('#certificate-group');
        var $certInput = $('#certificate');

        // Show the certificate field only for students (it is optional)
        function toggleCertificate() {
            if ($category.val() === 'Student') {
                $certGroup.slideDown(200);
            } else {
                $certGroup.slideUp(200);
                $certInput.val('');
                $certGroup.find('.error').text('');
            }
        }

        $category.on('change', toggleCertificate);
        toggleCertificate();

        // Write an error message under a field
        function setError(field, message) {
            $form.find('.error[data-for="' + field + '"]').text(message);
        }

        // Check the form when the visitor clicks Register
        $form.on('submit', function (event) {
            var valid = true;
            $form.find('.error').text('');

            var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            var phonePattern = /^[0-9+ ]{8,15}$/;

            if ($.trim($('#last_name').val()).length < 2) {
                setError('last_name', 'Enter your last name (at least 2 letters).');
                valid = false;
            }

            if ($.trim($('#first_name').val()).length < 2) {
                setError('first_name', 'Enter your first name (at least 2 letters).');
                valid = false;
            }

            if (!emailPattern.test($.trim($('#email').val()))) {
                setError('email', 'Enter a valid email, like name@example.com.');
                valid = false;
            }

            if (!phonePattern.test($.trim($('#phone').val()))) {
                setError('phone', 'Enter 8 to 15 characters: digits, spaces or +.');
                valid = false;
            }

            if ($.trim($('#institution').val()).length < 2) {
                setError('institution', 'Enter your organization or institution.');
                valid = false;
            }

            if ($category.val() === '') {
                setError('category', 'Choose your category.');
                valid = false;
            }

            if ($category.val() === 'Student') {
                var file = $certInput[0].files[0];
                var allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];

                if (file && allowedTypes.indexOf(file.type) === -1) {
                    setError('certificate', 'The file must be a PDF, JPG or PNG.');
                    valid = false;
                } else if (file && file.size > 2 * 1024 * 1024) {
                    setError('certificate', 'The file is too big (maximum 2 MB).');
                    valid = false;
                }
            }

            if ($('input[name="sessions[]"]:checked').length === 0) {
                setError('sessions', 'Choose at least one session.');
                valid = false;
            }

            if (!$('#terms').is(':checked')) {
                setError('terms', 'You must accept the terms.');
                valid = false;
            }

            if (!valid) {
                event.preventDefault();
                var $firstError = $form.find('.error:not(:empty)').first();
                $('html, body').animate({ scrollTop: $firstError.offset().top - 120 }, 300);
            }
        });
    }

    // Contact form
    var $contactForm = $('#contact-form');

    if ($contactForm.length > 0) {

        var $message = $('#message');
        var $count   = $('#message-count');

        // Show how many characters were typed
        function updateCount() {
            $count.text($message.val().length + ' / 2000');
        }

        $message.on('input', updateCount);
        updateCount();

        // Write an error message under a field
        function setContactError(field, text) {
            $contactForm.find('.error[data-for="' + field + '"]').text(text);
        }

        // Check the form when the visitor clicks Send
        $contactForm.on('submit', function (event) {
            var valid = true;
            $contactForm.find('.error').text('');

            var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if ($.trim($('#name').val()).length < 2) {
                setContactError('name', 'Enter your name (at least 2 letters).');
                valid = false;
            }

            if (!emailPattern.test($.trim($('#email').val()))) {
                setContactError('email', 'Enter a valid email, like name@example.com.');
                valid = false;
            }

            if ($.trim($('#subject').val()).length < 3) {
                setContactError('subject', 'Enter a subject (at least 3 characters).');
                valid = false;
            }

            if ($.trim($message.val()).length < 10) {
                setContactError('message', 'Write a message (at least 10 characters).');
                valid = false;
            }

            if (!valid) {
                event.preventDefault();
                var $firstError = $contactForm.find('.error:not(:empty)').first();
                $('html, body').animate({ scrollTop: $firstError.offset().top - 120 }, 300);
            }
        });
    }

});