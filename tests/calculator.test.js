const assert = require('node:assert/strict');
const { calculateCalories } = require('../assets/script.js');

assert.equal(calculateCalories(22, 'male', 170, 65, 'light'), 2400);
assert.equal(calculateCalories(25, 'female', 165, 60, 'moderate'), 2350);
assert.equal(calculateCalories(17, 'male', 170, 65, 'light'), null);
assert.equal(calculateCalories(22, 'male', 0, 65, 'light'), null);
assert.equal(calculateCalories(22, 'male', 170, 65, 'invalid'), null);
assert.equal(calculateCalories(22, '', 170, 65, 'light'), null);

console.log('PASS: 6 calculation and validation checks');
