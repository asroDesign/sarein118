import L from 'leaflet';
const target=document.querySelector('[data-canvas]');
const points=new Map();
document.querySelectorAll('.s118-property-grid [data-point]').forEach(card=>{
    const key=card.dataset.point;
    const [lat,lng]=key.split(',').map(Number);
    if (!lat || !lng || Math.abs(lat)>85 || Math.abs(lng)>180) return;
    if (!points.has(key)) points.set(key,document.createElement('div'));
    const link=card.querySelector('h3 a').cloneNode(true);
    link.className='block py-1';
    points.get(key).append(link);
});
if (!points.size) {
    target.className='notice';
    target.textContent='برای آگهی‌های این صفحه مختصاتی ثبت نشده است.';
} else {
    const map=L.map(target,{scrollWheelZoom:false,maxZoom:15});
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{
        attribution:'&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);
    const bounds=[];
    points.forEach((links,key)=>{
        const center=key.split(',').map(Number);
        bounds.push(center);
        L.circleMarker(center,{radius:11,color:'#fff',fillColor:'#5148ec',fillOpacity:0.95}).bindPopup(links).addTo(map);
    });
    map.fitBounds(bounds,{padding:[28,28],maxZoom:14});
    target.closest('details').addEventListener('toggle',()=>map.invalidateSize());
}
