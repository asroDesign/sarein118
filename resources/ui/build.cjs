const {writeFileSync} = require('node:fs');
const {icons} = require('@iconify-json/solar/icons.json');
const output = '../../public/estate/';
const names = {
  moon:'moon',phone:'phone-calling-rounded', image:'gallery', home:'home-2', grid:'widget-2', list:'buildings-2', users:'users-group-rounded',
  chat:'chat-round-dots', heart:'heart', wallet:'wallet', settings:'settings', arrow:'arrow-left',
  menu:'hamburger-menu', search:'magnifer', bell:'bell', logout:'logout-2', add:'add-circle',
  box:'box', referral:'user-plus', folder:'folder', sort:'sort', sliders:'tuning-2',
  form:'checklist', system:'settings-minimalistic', seo:'global', sms:'letter', contacts:'notebook',
  blog:'document-text', faq:'question-circle', calendar:'calendar', clock:'clock-circle',
  edit:'pen', delete:'trash-bin-trash', restore:'restart', close:'close-circle', user:'user',
  send:'plain', minus:'minus-circle', file:'paperclip', ticket:'ticket', fire:'fire', check:'check-circle'
};
const symbols = Object.entries(names).map(([id,name])=>{
  const icon = icons[`${name}-bold-duotone`];
  if (!icon) throw Error(name);
  return `<symbol id="i-${id}" viewBox="0 0 24 24">${icon.body}</symbol>`;
});
writeFileSync(output+'solar.svg',`<svg xmlns="http://www.w3.org/2000/svg"><!-- Solar by 480 Design, via Iconify, CC BY 4.0 https://creativecommons.org/licenses/by/4.0/ -->${symbols.join('\n')}</svg>`);
require('esbuild').buildSync({entryPoints:['charts.js'],outfile:output+'charts.js',bundle:true,supported:{'template-literal':false},minify:true,legalComments:'inline'});
// Inline a standalone Solar glyph in the public call link.
writeFileSync(output+'phone.svg', `<svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24"><!-- Solar by 480 Design, via Iconify, CC BY 4.0 https://creativecommons.org/licenses/by/4.0/ -->${icons['phone-calling-rounded-bold'].body}</svg>`);
require('esbuild').buildSync({entryPoints:['discovery.js'],outfile:output+'discovery.js',bundle:true,minify:true,legalComments:'inline',banner:{js:'/*! QR Code Generator, Copyright (c) 2009 Kazuhiko Arase, MIT License https://opensource.org/licenses/MIT */'}});
require('esbuild').buildSync({entryPoints:['map.js'],outfile:output+'map.js',bundle:true,minify:true,legalComments:'inline'});
require('esbuild').buildSync({entryPoints:['node_modules/leaflet/dist/leaflet.css'],outfile:output+'map.css',loader:{'.png':'dataurl'},minify:true});
writeFileSync(output+'leaflet.LICENSE.txt',require('node:fs').readFileSync('node_modules/leaflet/LICENSE','utf8').replace(/\r/g,''));
for(const name of ['pannellum.js','pannellum.css','COPYING']) {
  const path='node_modules/pannellum/'+(name==='COPYING'?'':'build/')+name;
  writeFileSync(output+(name==='COPYING'?'pannellum.LICENSE.txt':name),require('node:fs').readFileSync(path,'utf8').replace(/\r/g,'').replace(/[ \t]+$/gm,''));
}
require('esbuild').buildSync({entryPoints:['jalali.js'],outfile:output+'jalali.js',bundle:true,minify:true,
  banner:{js:'/*! jalaali-js | '+require('node:fs').readFileSync('node_modules/jalaali-js/LICENSE','utf8').trim()+' */'}});
