import { API_URL } from "../config.js";
import { readResponse } from "./http.js";

export async function getDomaines() 
{
    const response = await fetch(API_URL);
    const domaines = await readResponse(response);

    if (!Array.isArray(domaines)) {
        throw new Error(domaines.message || "La liste reçue du serveur n'est pas valide.");
    }

    return domaines;
}

export async function createDomaine(domaine) 
{
    const response = await fetch(API_URL, 
    {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(domaine)
    });
    const result = await readResponse(response);

    if (!result.success) 
    {
        throw new Error(result.message || "Le domaine n'a pas pu être ajouté.");
    }

    return result;
}