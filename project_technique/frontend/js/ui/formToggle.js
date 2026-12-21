import { resetForm } from "./domaineForm.js";

const section = document.getElementById("section-form");
const btnAjouter = document.getElementById("btn-show-form");
const btnAnnuler = document.getElementById("btn-cancel-form");

export function initFormToggle() 
{
    btnAjouter.addEventListener("click", () => section.classList.remove("hidden"));

    btnAnnuler.addEventListener("click", () => 
    {
        section.classList.add("hidden");
        resetForm(); //restores the "form fields" (deascrion and name bare) to their initial values (usually empty).
    });
}