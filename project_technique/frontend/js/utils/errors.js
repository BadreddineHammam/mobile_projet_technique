import { toast } from "../ui/toast.js";

export function showError(error, message = error.message) //The default value is only used when you don't provide the second argument (or pass undefined)
{
    console.error(error);
    toast(message, "error");
}



// function test(a, b = a + 10) { Default parametters 
//     console.log(b);
// }

// test(5); // 15
// test(5, 20); // 20