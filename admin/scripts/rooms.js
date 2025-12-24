let add_room_form = document.getElementById('add_room_form');

add_room_form.addEventListener('submit', function (e) {
    e.preventDefault();
    add_room();
});

function add_room() {
    let data = new FormData();
    data.append('add-room', '');
    data.append('name', add_room_form.elements['name'].value);
    data.append('area', add_room_form.elements['area'].value);
    data.append('price', add_room_form.elements['price'].value);
    data.append('quantity', add_room_form.elements['quantity'].value);
    data.append('guests', add_room_form.elements['guests'].value);
    data.append('desc', add_room_form.elements['desc'].value);

    let features = [];
    // Get all feature checkboxes using querySelectorAll - this always returns a NodeList
    const featureCheckboxes = add_room_form.querySelectorAll('input[name="features"]:checked');
    featureCheckboxes.forEach(el => {
        features.push(el.value);
    });

    let facilities = [];
    // Get all facility checkboxes using querySelectorAll - this always returns a NodeList
    const facilityCheckboxes = add_room_form.querySelectorAll('input[name="facilities"]:checked');
    facilityCheckboxes.forEach(el => {
        facilities.push(el.value);
    });

    data.append('features', JSON.stringify(features));
    data.append('facilities', JSON.stringify(facilities));

    // Add debugging
    console.log('Submitting room data:', {
        name: add_room_form.elements['name'].value,
        area: add_room_form.elements['area'].value,
        price: add_room_form.elements['price'].value,
        quantity: add_room_form.elements['quantity'].value,
        guests: add_room_form.elements['guests'].value,
        desc: add_room_form.elements['desc'].value,
        features: features,
        facilities: facilities
    });

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms_crud.php", true);

    xhr.onload = function () {
        console.log('Server response:', this.responseText); // Debug response
        
        var myModal = document.getElementById('add-room');
        var modal = bootstrap.Modal.getInstance(myModal);
        if (modal) {
            modal.hide();
        }

        if (this.responseText.trim() == '1') {
            alert('success', 'New Room added!');
            add_room_form.reset();
            get_all_rooms();
        } else {
            alert('error', 'Server Error: ' + this.responseText);
            console.error('Server error response:', this.responseText);
        }
    }

    xhr.onerror = function () {
        console.error('Network error occurred');
        alert('error', 'Network error occurred!');
    }

    xhr.send(data);
}

function get_all_rooms() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function () {
        document.getElementById('room-data').innerHTML = this.responseText;
    }
    xhr.send('get_all_rooms');
}

// Only add one window.onload listener
window.onload = function () {
    get_all_rooms();
}

let edit_room_form = document.getElementById('edit_room_form');

function edit_details(id) {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function () {
        let data = JSON.parse(this.responseText);

        edit_room_form.elements['name'].value = data.roomdata.name;
        edit_room_form.elements['area'].value = data.roomdata.area;
        edit_room_form.elements['price'].value = data.roomdata.price;
        edit_room_form.elements['quantity'].value = data.roomdata.quantity;
        edit_room_form.elements['guests'].value = data.roomdata.person;
        edit_room_form.elements['desc'].value = data.roomdata.description;
        edit_room_form.elements['room_id'].value = data.roomdata.id;

        // Clear all checkboxes first and set selected ones using querySelectorAll
        const editFeatureCheckboxes = edit_room_form.querySelectorAll('input[name="features"]');
        editFeatureCheckboxes.forEach(el => {
            el.checked = data.features.includes(Number(el.value));
        });

        const editFacilityCheckboxes = edit_room_form.querySelectorAll('input[name="facilities"]');
        editFacilityCheckboxes.forEach(el => {
            el.checked = data.facilities.includes(Number(el.value));
        });
    }
    xhr.send('get_room=' + id);
}

edit_room_form.addEventListener('submit', function (e) {
    e.preventDefault();
    submit_edit_room();
});

function submit_edit_room() {
    let data = new FormData();
    data.append('edit_room', '');
    data.append('room_id', edit_room_form.elements['room_id'].value);
    data.append('name', edit_room_form.elements['name'].value);
    data.append('area', edit_room_form.elements['area'].value);
    data.append('price', edit_room_form.elements['price'].value);
    data.append('quantity', edit_room_form.elements['quantity'].value);
    data.append('guests', edit_room_form.elements['guests'].value);
    data.append('desc', edit_room_form.elements['desc'].value);

    let features = [];
    const editFeatureChecked = edit_room_form.querySelectorAll('input[name="features"]:checked');
    editFeatureChecked.forEach(el => {
        features.push(el.value);
    });

    let facilities = [];
    const editFacilityChecked = edit_room_form.querySelectorAll('input[name="facilities"]:checked');
    editFacilityChecked.forEach(el => {
        facilities.push(el.value);
    });

    data.append('features', JSON.stringify(features));
    data.append('facilities', JSON.stringify(facilities));

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms_crud.php", true);

    xhr.onload = function () {
        var myModal = document.getElementById('edit-room');
        var modal = bootstrap.Modal.getInstance(myModal);
        if (modal) {
            modal.hide();
        }

        if (this.responseText == 1) {
            alert('success', 'Room Edited!');
            edit_room_form.reset();
            get_all_rooms();
        } else {
            alert('error', 'Server Down!');
        }
    }
    xhr.send(data);
}

function toggle_status(id, val) {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function () {
        if (this.responseText == 1) {
            alert('success', 'Status toggled!');
            get_all_rooms();
        } else if (this.responseText == 2) {
            alert('info', 'Status already set to desired value!');
        } else {
            alert('error', 'Server Down!');
        }
    }
    xhr.send('toggle_status=' + id + '&value=' + val);
}

let add_image_form = document.getElementById('add_image_form')

add_image_form.addEventListener('submit', function (e) {
    e.preventDefault();
    add_image();
})

function add_image() {
    let data = new FormData();
    let imageInput = add_image_form.elements['image'];

    if (imageInput.files.length > 0) {
        data.append('image', imageInput.files[0]);
    } else {
        alert('error', 'Please select an image file to upload.');
        return;
    }
    data.append('room_id', add_image_form.elements['room_id'].value);
    data.append('add_image', '');

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms_crud.php", true);

    xhr.onload = function () {
        if (this.responseText == 'inv_img') {
            alert('error', "only JPG,WEBP and PNG allowed", 'image-alert');
        } else if (this.responseText == 'inv_size') {
            alert('error', 'Image should be less than 2MB!', 'image-alert');
        } else if (this.responseText == 'upd_failed') {
            alert('error', 'Image upload failed. SERVER DOWN!', 'image-alert');
        } else {
            alert('success', 'New image added!', 'image-alert');
            room_images(add_image_form.elements['room_id'].value, document.querySelector('#room-images .modal-title').innerText)
            add_image_form.reset();
        }
    }
    xhr.send(data);
}

function room_images(id, rname) {
    document.querySelector('#room-images .modal-title').innerText = rname;
    add_image_form.elements['room_id'].value = id;
    add_image_form.elements['image'].value = "";

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function () {
        document.getElementById('room-image-data').innerHTML = this.responseText;
    }
    xhr.send('get_room_images=' + id);
}

function rem_image(img_id, room_id) {
    let data = new FormData();

    data.append('image_id', img_id);
    data.append('room_id', room_id);
    data.append('rem_image', '');

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms_crud.php", true);

    xhr.onload = function () {
        if (this.responseText == 1) {
            alert('success', "Image Removed", 'image-alert');
            room_images(add_image_form.elements['room_id'].value, document.querySelector('#room-images .modal-title').innerText)
        } else {
            alert('error', 'Image removal failed!', 'image-alert');
        }
    }
    xhr.send(data);
}

function thumb_image(img_id, room_id) {
    let data = new FormData();

    data.append('image_id', img_id);
    data.append('room_id', room_id);
    data.append('thumb_image', '');

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms_crud.php", true);

    xhr.onload = function () {
        if (this.responseText == 1) {
            alert('success', "Image Thumbnail Changed!", 'image-alert');
            room_images(add_image_form.elements['room_id'].value, document.querySelector('#room-images .modal-title').innerText)
        } else {
            alert('error', 'Thumbnail removal failed!', 'image-alert');
        }
    }
    xhr.send(data);
}

function remove_room(room_id) {
    if (confirm("ARE YOU SURE, YOU WANT TO DELETE THIS ROOM?")) {
        let data = new FormData();
        data.append('room_id', room_id);
        data.append('remove_room', '');

        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/rooms_crud.php", true);

        xhr.onload = function () {
            if (this.responseText == 1) {
                alert('success', "Room has been removed!");
                get_all_rooms();
            } else {
                alert('error', 'Room removal failed!');
            }
        }
        xhr.send(data);
    }
}