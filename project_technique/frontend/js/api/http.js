export async function readResponse(response) 
{
    let data;

    try 
    {
        data = await response.json();
    } 
    catch 
    {
        throw new Error("Le serveur a renvoyé une réponse invalide. Vérifiez la configuration PHP et MySQL.");
    }

    if (!response.ok) 
    {
        throw new Error(data.message || `Erreur du serveur (${response.status})`);
    }

    return data;
}