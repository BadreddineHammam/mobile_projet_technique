export function createCell(value)
{
    const cell = document.createElement("td");
    cell.className = "px-4 py-3";
    cell.textContent = value ?? "";
    return cell;
}

export function createRow(values)
{
    const row = document.createElement("tr");
    row.append(...values.map(createCell)); // add multiple elements at once. i mean this threen dots (...)
    return row;
}

export function createMessageRow(message, columns)
{
    const row = createRow([message]); // massage is arrays of element
    row.firstChild.classList.add("text-gray-500");
    row.firstChild.colSpan = columns;
    return row;
}




