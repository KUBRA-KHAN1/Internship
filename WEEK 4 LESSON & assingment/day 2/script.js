
// Step 1: Select HTML elements

const title = document.querySelector("#title");

const description = document.querySelector("#description");

const button = document.querySelector("#changeBtn");


// Step 2: Add click event

button.addEventListener("click", function() {

    // Change heading text

    title.textContent = "JavaScript Changed This Page!";

    // Change paragraph text

    description.textContent = "DOM is working successfully!";

    // Toggle dark mode

    document.body.classList.toggle("active");

});
