// What the app does with "domaines": connects API and UI.
import { getDomaines, createDomaine } from "../api/domaineApi.js";
import { renderDomaines } from "../ui/domaineTable.js";
import { resetForm } from "../ui/domaineForm.js";
import { toast } from "../ui/toast.js";
import { showError } from "../utils/errors.js";

export async function loadDomaines() 
{
    renderDomaines(await getDomaines());
}

export async function addDomaine(domaine) 
{
    let result;

    try 
    {
        result = await createDomaine(domaine);
    } 
    catch (error) 
    {
        showError(error); // conzole log
        return;
    }

    resetForm();
    toast(result.message);

    try 
    {
        await loadDomaines();
    } 
    catch (error) 
    {
        showError(error, "Le domaine a été ajouté, mais la liste n'a pas pu être actualisée.");
    }
}