import { createRow, createMessageRow } from "./tableElements.js";

const tbody = document.getElementById("table-domaines-body");

export function renderDomaines(domaines) 
{
    if (domaines.length === 0) 
    {
        tbody.replaceChildren(createMessageRow("Aucun domaine pour le moment.", 3));
        return;
    }

    const rows = domaines.map((d) => createRow([d.id, d.nom, d.description]));
    tbody.replaceChildren(...rows);
}




// const domaines = [
//     {
//         id: 1,
//         nom: "Développement Web",
//         description: "HTML, CSS, JavaScript"
//     },
//     {
//         id: 2,
//         nom: "Réseaux",
//         description: "Configuration des réseaux informatiques"
//     },
//     {
//         id: 3,
//         nom: "Design",
//         description: "UI/UX et Photoshop"
//     }
// ];