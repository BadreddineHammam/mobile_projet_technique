const button = document.getElementById("enregister");

export function setLoading(isLoading) 
{
    button.disabled = isLoading;
    button.textContent = isLoading ? "En cours ..." : "Enregistrer";
}