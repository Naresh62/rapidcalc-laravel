import assert from 'node:assert/strict';
import {previewExpression as preview} from './preview.js';
let count=0;
for(const text of ['45+','45-','45*','45/','45^','45*-','45+-']){const p=preview(text);assert.equal(p.state,'pending',text);assert.equal(p.value,45,text);assert.equal(p.message,'Enter the next number.');count++;}
for(const [text,value] of [['45*2',90],['2+3*',5],['200+10%*',220]]){assert.equal(preview(text).value,value);count++;}
for(const text of ['45/0','sqrt(-1)','1/0*','2*(3+','(','-']){assert.equal(preview(text).state,'error',text);assert.equal(preview(text).value,null);count++;}
assert.equal(preview('').value,0);count++;
console.log(`Homepage display: ${count} preview/error scenarios passed.`);
