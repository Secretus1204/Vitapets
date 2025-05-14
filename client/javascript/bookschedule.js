document.querySelector('.addinput').addEventListener('click', function(e) {
    e.preventDefault();
    const numPets = parseInt(document.querySelector('.number').value, 10);
    const petsFields = document.getElementById('petsFields');
    petsFields.innerHTML = ''; // Clear previous fields

    if (isNaN(numPets) || numPets < 2) {
        petsFields.innerHTML = '<p style="color:red;">Please enter a number greater than 1 to add more pets.</p>';
        adjustFilloutHeight();
        return;
    }

    for (let i = 2; i <= numPets; i++) {
        petsFields.innerHTML += `
            <div class="details"><p>Pet's Name ${i}</p><p>Pet's Species ${i}</p></div>
            <div class="tagilid">
                <input type="text" placeholder="Pet's Name ${i}" class="name" name="pet_name_${i}">
                <select name="species_${i}">
                    <option value="dog">Dog</option>
                    <option value="cat">Cat</option>
                    <option value="bird">Bird</option>
                    <option value="rabbit">Rabbit</option>
                    <option value="goat">Goats</option>
                    <option value="rat/mouse">Rats/Mice</option>
                    <option value="fish">Fishes</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="details"><p>Pet's Gender ${i}</p><p>Pet's Birth Date ${i}</p></div>
            <div class="tagilid">
                <select class="name" name="pet_gender_${i}">
                    <option value="">Select Gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
                <input type="date" class="name" name="pet_birthdate_${i}">
            </div>
            <div class="details"><p>Pet's Color Marking ${i}</p></div>
            <div class="tagilid">
                <input type="text" placeholder="Pet's Color Marking ${i}" class="name" name="pet_color_${i}">
            </div>
            <hr>
        `;
    }
    adjustFilloutHeight();
});

function adjustFilloutHeight() {
    const fillout = document.querySelector('.fillout');
    const filloutContainer = document.querySelector('.fillout-Container');
    fillout.style.height = 'auto';
    fillout.style.height = filloutContainer.scrollHeight + 50 + 'px';
}