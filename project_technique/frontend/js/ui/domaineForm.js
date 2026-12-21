// Form data: read, reset, submit.
import { setLoading } from "./submitButton.js";

const form = document.getElementById("form-domaine");

function getValues() 
{
    return {
        nom: document.getElementById("nom").value,
        description: document.getElementById("description").value
    };
}

export function resetForm() 
{
    form.reset();
}

export function onFormSubmit(handler) 
{
    form.addEventListener("submit", async (event) => {
        event.preventDefault();
        setLoading(true);

        try 
        {
            await handler(getValues()); //"JavaScript, wait until the backend request finishes, then give me the result so I can use it."
        }
        finally 
        {
            setLoading(false);
        }
    });
}