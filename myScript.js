function caculateAge (yearBorn) {
    var currentTime = new Date();
    var currentYear = new Date().getFullYear();
    return currentYear - yearBorn;
} 
var name = prompt("What is your name?");
var yearBorn = prompt("What year were you born?");
var age = caculateAge(yearBorn);
console.log("Hello " + name + "! You are " + age + " years old.");