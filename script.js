const menuOpenButton = document.querySelector("#menu-open-button");
const menuCloseButton = document.querySelector("#menu-close-button");

menuOpenButton.addEventListener("click", () => {
    document.body.classList.toggle("show-mobile-menu");
});

menuCloseButton.addEventListener("click", () => menuOpenButton.click());

function loadMenu() {
    let xhr = new XMLHttpRequest();
    xhr.onload = function () {
        if (this.status === 200) {
            let products = JSON.parse(this.responseText);
            let menuContainer = document.getElementById("dynamicMenuList");
            let html = ""; 
            products.forEach(p => {
                html += `
                <li class="menu-item">
                    <img src="${p.image}" alt="${p.name}" class="menu-image">
                    <h3 class="name">${p.name}</h3>
                    <p class="text">Price: ${p.price} EGP</p>
                </li>`;
            });
            menuContainer.innerHTML = html; 
        }
    };
    xhr.open("GET", "menu.json");
    xhr.send();
}

window.addEventListener("load", loadMenu);

const contactForm = document.querySelector(".contact-form");
if(contactForm) {
    contactForm.addEventListener("submit", function(e) {
        e.preventDefault(); 
        
        let formData = {
            name: this.querySelector('input[type="text"]').value,
            email: this.querySelector('input[type="email"]').value,
            message: this.querySelector('textarea').value
        };

        let xhr = new XMLHttpRequest();
        xhr.onload = function() {
            if (this.status === 200) {
                let response = JSON.parse(this.responseText);
                const resText = document.getElementById("formResponse");
                resText.innerText = response.message;
                resText.style.color = response.status === "success" ? "green" : "red";
                if(response.status === "success") contactForm.reset();
            }
        };
        xhr.open("POST", "server.php");
        xhr.setRequestHeader("Content-Type", "application/json");
        xhr.send(JSON.stringify(formData));
    });
}