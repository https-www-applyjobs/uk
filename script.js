document.getElementById('jobForm').addEventListener('submit', function (e) {
    e.preventDefault(); // prevent default submission

    const name = document.getElementById('fullName').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    const position = document.getElementById('position').value;

    if (name && email && phone && position) {
        alert('Application Submitted Successfully!');
        this.reset(); // reset form
    } else {
        alert('Please fill all required fields.');
    }
});