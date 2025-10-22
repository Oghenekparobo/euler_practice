var limit = 4000000;
var x = 0;
var y = 1;

var sum = 0;

while (x <= limit) {
  if (x % 2 === 0) sum += x;
  var next = x + y;
  x = y;
  y = next;
}

console.log(sum);
