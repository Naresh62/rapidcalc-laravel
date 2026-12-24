import assert from 'node:assert/strict';
import {entryDisplay as show} from './entry-display.js';
const cases=[['','0'],['468','468'],['468*','468'],['468*6','6'],['2+3*4','4'],['45/0','0'],['45+','45'],['45*-2','-2'],['-2','-2'],['200+10%','10%'],['.5+0.25','0.25'],['sqrt(81)','81'],['pi','π'],['1e-7*6','6'],['2^-3','-3'],['468*6+','6']];
for(const [input,expected] of cases)assert.equal(show(input),expected,input);
console.log(`Equals mode: ${cases.length} input display scenarios passed.`);
