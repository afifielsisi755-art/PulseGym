/* PulseGym shared formatting for numbers, dates and statuses */
const EN_MONTHS = ['January','February','March','April','May','June','July','August','September','October','November','December'];
const EN_DAYS = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
const EN_STATUS = {Booked:'Booked',Completed:'Completed',Cancelled:'Cancelled',Active:'Active',Expired:'Expired',Paid:'Paid',Failed:'Failed',Membership:'Membership',Session:'Session',Card:'Card',Cash:'Cash',Wallet:'Wallet'};
function esc(s){return String(s==null?'':s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
function money(n){return Number(n||0).toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2})+' EGP';}
function formatDate(value){if(!value)return '—';const d=new Date(String(value).replace(' ','T'));if(isNaN(d))return '—';return EN_DAYS[d.getDay()]+' '+d.getDate()+' '+EN_MONTHS[d.getMonth()]+' '+d.getFullYear();}
function formatDateShort(value){if(!value)return '—';const d=new Date(String(value).replace(' ','T'));if(isNaN(d))return '—';return d.getDate()+' '+EN_MONTHS[d.getMonth()]+' '+d.getFullYear();}
function formatTime(value){if(!value)return '—';const d=new Date(String(value).replace(' ','T'));if(isNaN(d))return '—';let h=d.getHours();const m=String(d.getMinutes()).padStart(2,'0');const suffix=h<12?'AM':'PM';h=h%12||12;return h+':'+m+' '+suffix;}
function relativeTime(value){const diff=new Date(String(value).replace(' ','T'))-new Date();if(Math.abs(diff)<3600000)return diff>=0?'Soon':'A moment ago';const hours=Math.round(diff/3600000);if(Math.abs(hours)<24)return hours>0?'in '+hours+' hours':Math.abs(hours)+' hours ago';const days=Math.round(diff/86400000);return days>0?'in '+days+' days':Math.abs(days)+' days ago';}
function statusBadge(status){const cls=String(status).toLowerCase();return `<span class="badge ${esc(cls)}"><span class="dot"></span>${esc(EN_STATUS[status]||status)}</span>`;}
function emptyRow(cols,text){return `<tr><td colspan="${cols}"><div class="empty"><i class="fa-regular fa-folder-open"></i>${esc(text)}</div></td></tr>`;}
