$(document).ready(function() {
    $('.datepicker').datepicker({
        
    });
});

function validateForm() {
    var email = document.getElementById('email').value;
    var guests = document.getElementById('guests').value;

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        alert('Please enter a valid email address.');
        return false;
    }

    var numGuests = parseInt(guests);
    if (isNaN(numGuests) || numGuests < 1 || numGuests > 15) {
        alert('Please enter a valid number of guests (1-15).');
        return false;
    }

    return true;
}
