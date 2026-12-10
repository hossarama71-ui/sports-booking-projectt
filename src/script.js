var bookingForm = document.getElementById('bookingForm');

if (bookingForm) {
    var fullnameInput = document.getElementById('fullname');
    var phoneInput = document.getElementById('phone');
    var courtSelect = document.getElementById('court');
    var bdateInput = document.getElementById('bdate');
    var btimeInput = document.getElementById('btime');
    var availabilityMsg = document.getElementById('availabilityMsg');

    phoneInput.addEventListener('input', function () {
        var phoneError = document.getElementById('phoneError');
        if (phoneInput.value.length > 0 && phoneInput.value.length !== 10) {
            phoneError.textContent = 'Phone number must be 10 digits';
            phoneError.style.display = 'block';
        } else {
            phoneError.textContent = '';
            phoneError.style.display = 'none';
        }
    });

    function checkSlotAvailability() {
        var courtId = courtSelect.value;
        var bdate = bdateInput.value;
        var btime = btimeInput.value;

        var summaryBox = document.getElementById('courtSummary');
        summaryBox.textContent = 'Selected Court: ' + courtSelect.options[courtSelect.selectedIndex].text;

        if (courtId && bdate && btime && availabilityMsg) {
            fetch('check_availability.php?court_id=' + encodeURIComponent(courtId) + '&bdate=' + encodeURIComponent(bdate) + '&btime=' + encodeURIComponent(btime))
                .then(function (response) {
                    return response.text();
                })
                .then(function (data) {
                    if (data.trim() === 'booked') {
                        availabilityMsg.textContent = 'Warning: This court is already booked at this date and time.';
                        availabilityMsg.style.color = 'red';
                    } else {
                        availabilityMsg.textContent = 'Good news: This time slot is available!';
                        availabilityMsg.style.color = 'green';
                    }
                });
        }
    }

    courtSelect.addEventListener('change', checkSlotAvailability);
    bdateInput.addEventListener('change', checkSlotAvailability);
    btimeInput.addEventListener('change', checkSlotAvailability);

    bookingForm.addEventListener('submit', function (e) {
        var isValid = true;

        document.getElementById('fullnameError').style.display = 'none';
        document.getElementById('phoneError').style.display = 'none';
        document.getElementById('bdateError').style.display = 'none';
        document.getElementById('btimeError').style.display = 'none';

        if (fullnameInput.value.trim() === '') {
            document.getElementById('fullnameError').textContent = 'Please enter your full name';
            document.getElementById('fullnameError').style.display = 'block';
            isValid = false;
        }

        if (phoneInput.value.trim() === '' || phoneInput.value.length !== 10 || isNaN(phoneInput.value)) {
            document.getElementById('phoneError').textContent = 'Please enter a valid 10 digit phone number';
            document.getElementById('phoneError').style.display = 'block';
            isValid = false;
        }

        if (bdateInput.value === '') {
            document.getElementById('bdateError').textContent = 'Please select a date';
            document.getElementById('bdateError').style.display = 'block';
            isValid = false;
        }

        if (btimeInput.value === '') {
            document.getElementById('btimeError').textContent = 'Please select a time';
            document.getElementById('btimeError').style.display = 'block';
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
        }
    });
}