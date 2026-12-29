import ApexCharts from 'apexcharts';

const panel = document.querySelector('[data-activity]');

const number = n => Math.round(n).toLocaleString('fa-IR');
const date = new Intl.DateTimeFormat('fa-IR-u-ca-persian',{month:'numeric',day:'numeric'});
const shared = {
  fontFamily:'Estate, sans-serif',foreColor:'#52637d', toolbar:{show:false},
  animations:{enabled: !matchMedia('(prefers-reduced-motion: reduce)').matches}
};
const colors = ['#5d87ff','#49beff','#ffae1f'];
if (panel) {
const days = JSON.parse(panel.dataset.activity);
const range = document.querySelector('#period');
function options() {
  const rows = days.slice(-Number(range.value));
  return {
    plotOptions:{bar:{borderRadius:rows.length===7 ? 4 : 2,columnWidth:rows.length===7 ? '55%' : '74%'}},
    series:[{name:'ثبت آگهی',data:rows.map(d=>d.count)}, {name:'فعال از این تعداد',data:rows.map(d=>d.active)}],
    xaxis:{categories:rows.map(d=>date.format(new Date(d.date+'T12:00:00'))),axisTicks:{show:false},axisBorder:{show:false},labels:{rotate:0,hideOverlappingLabels:true,trim:false}},
    yaxis:{min:0,max:Math.max(4,...rows.map(d=>d.count)),forceNiceScale:true,labels:{formatter:number}},
  };
}
const bars = new ApexCharts(panel,{
  ...options(),chart:{...shared,type:'bar',height:280},colors,legend:{show:false},
  stroke:{width:2,colors:['transparent']},
  grid:{borderColor:'#e8edf4',strokeDashArray:4},dataLabels:{enabled:false},tooltip:{y:{formatter:number}}
});
bars.render();
range.addEventListener('change',()=>bars.updateOptions(options()));
const ring = document.querySelector('[data-distribution]');
const series = JSON.parse(ring.dataset.distribution);
if(series.some(Boolean)) new ApexCharts(ring,{
  chart:{...shared,type:'donut',height:154,sparkline:{enabled:true}}, series,
  colors:[colors[0],colors[2],'#e7efff'],labels:['فعال','در انتظار','سایر'],
  dataLabels:{enabled:false},stroke:{width:2},tooltip:{y:{formatter:number}},
  plotOptions:{pie:{donut:{size:'76%',labels:{show:true,name:{show:false},value:{offsetY:6,formatter:number},total:{show:true,formatter:()=>number(series.reduce((a,b)=>a+b,0))}}}}}
}).render();
const trend = document.querySelector('[data-trend]');
new ApexCharts(trend,{
  chart:{...shared,type:'area',height:64,sparkline:{enabled:true}},colors:['#13deb9'],
  series:[{name:'استعلام قیمت ملک',data:days.slice(-7).map(d=>d.requests)}],
  xaxis:{categories:days.slice(-7).map(d=>date.format(new Date(d.date+'T12:00:00')))},
  yaxis:{min:0},stroke:{curve:'smooth',width:2.5},tooltip:{y:{formatter:number}}
}).render();

}
const traffic = document.querySelector('[data-traffic]');
if (traffic) {
  const rows = JSON.parse(traffic.dataset.traffic);
  new ApexCharts(traffic, {
    chart:{...shared,type:'area',height:300},colors,stroke:{width:2},dataLabels:{enabled:false},
    series:['view','phone'].map((key,i)=>({name:i?'کلیک تلفن':'بازدید ملک',data:Object.values(rows).map(day=>day[key])})),
    xaxis:{categories:Object.keys(rows).map(d=>date.format(new Date(d+'T12:00:00'))),tickAmount:Math.min(10,Object.keys(rows).length)},
    yaxis:{min:0,labels:{formatter:number}}
  }).render();
}
const categories = document.querySelector('[data-categories]');
if (categories) {
  const values = JSON.parse(categories.dataset.categories);
  new ApexCharts(categories, {
    chart:{...shared,type:'donut',height:310},dataLabels:{enabled:false},series:Object.values(values).map(Number),
    labels:Object.keys(values).map(label=>label.replace(/[<>]/g,'')),legend:{position:'bottom'}
  }).render();
}
const heat = document.querySelector('[data-heat]');
if (heat) {
  const names=['شنبه','یکشنبه','دوشنبه','سه‌شنبه','چهارشنبه','پنجشنبه','جمعه'];
  const series=JSON.parse(heat.dataset.heat).map((row,i)=>({name:names[i],data:row.map((y,h)=>({x:`${h}:00`,y}))}));
  new ApexCharts(heat,{
    chart:{...shared,type:'heatmap',height:290},series:series.reverse(),colors:['#5d87ff'],
    dataLabels:{enabled:false},plotOptions:{heatmap:{radius:4,shadeIntensity:0.8}},
    xaxis:{labels:{rotate:-45}},tooltip:{y:{formatter:number}}
  }).render();
}
