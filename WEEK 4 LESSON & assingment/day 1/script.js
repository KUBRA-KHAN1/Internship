
// 1. Console.log
console.log("Hello World");
console.log("Welcome to JavaScript");


// 2. Variables (let and const)
let age = 20;
const name = "Kubra";

console.log("Name:", name);
console.log("Age:", age);

age = 21;
console.log("Updated Age:", age);


// 3. Data Types
let studentName = "Kubra"; 
let marks = 90;
let isStudent = true;

let subjects = ["HTML", "CSS", "JavaScript"];

let student = {
    name: "Kubra",
    age: 21,
    course: "Web Development"
};

console.log(studentName);
console.log(marks);
console.log(isStudent);
console.log(subjects);
console.log(student);


// 4. Functions
function greet(name) {
    return "Hello " + name;
}

console.log(greet("Kubra"));


// 5. Conditions (if / else)
let studentAge = 20;

if (studentAge >= 18) {
    console.log("You are an adult");
} 
else {
    console.log("You are under 18");
}


// 6. For Loop (1 to 10)
for (let i = 1; i <= 10; i++) {
    console.log(i);
}


// 7. Addition of numbers 1 to 10
let sum = 0;

for (let i = 1; i <= 10; i++) {
    sum = sum + i;
}

console.log("Total Sum:", sum);


// 8. Even Numbers (1 to 10)
for (let i = 1; i <= 10; i++) {
    if (i % 2 === 0) {
        console.log(i);
    }
}


// 9. Odd Numbers (1 to 10)
for (let i = 1; i <= 10; i++) {
    if (i % 2 !== 0) {
        console.log(i);
    }
}


// 10. Even or Odd Function
function checkNumber(number) {

    if (number % 2 === 0) {
        return "even";
    } 
    else {
        return "odd";
    }

}

console.log(checkNumber(4));
console.log(checkNumber(7));


// 11. Array with For...of Loop
const names = ["Aisha", "Bilal", "Sara"];

for (const name of names) {
    console.log("Hello " + name);
}


// 12. JavaScript DOM Button Function
function showMessage() {
    document.getElementById("message").innerHTML =
    "JavaScript is Working!";
}
