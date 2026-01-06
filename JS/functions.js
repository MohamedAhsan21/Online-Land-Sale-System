// Home page dynamic featured ads

document.addEventListener('DOMContentLoaded', function () {

    // Fetch ads from the database using PHP - fetch_properties.PHP

    fetch('fetch_properties.php')
        .then(response => response.json())
        .then(properties => {
            const propertyList = document.querySelector('.property-list');

            // Clear existing ads in home 

            propertyList.innerHTML = '';

            // Loop through each ad and dynamically add it to the page

            properties.forEach(property => {
                const propertyDiv = document.createElement('div');
                propertyDiv.classList.add('property');

                // Insert ad details into html

                propertyDiv.innerHTML = `
                    <img src="${property.image_paths}" alt="${property.title}">
                    <h3>${property.title}</h3>
                    <p>Price: Rs.${property.price}</p>
                    <a href="#" class="details-btn">View Details</a>
                `;

                // Append the ads to the list

                propertyList.appendChild(propertyDiv);
            });
        })
        .catch(error => console.error('Error fetching properties:', error));
});

// Footer current year

window.onload = function() {
    const year = new Date().getFullYear();
    document.getElementById("year").textContent = year;
};

// Feedback JS

function submitFeedback() {
    document.write("Thank you for your feedback");
    return true;
}

