module.exports = {
  content: ['../views/estate/**/*.blade.php', '../js/Layouts/EstateAdminLayout.vue','../js/Pages/Dashboard.vue'],
  theme: { extend: {
    keyframes: {
      'phone-ring': {
        '0%, 24%, 100%': { transform: 'rotate(0deg)' },
        '6%, 18%': { transform: 'rotate(-15deg)' },
        '12%': { transform: 'rotate(15deg)' }
      }
    },
    animation: { 'phone-ring': 'phone-ring 2.6s ease-in-out infinite' },
    fontFamily: { sans: ['Estate','IRANSans-web','sans-serif'] },
    boxShadow: { sheet:'0 2px 10px rgba(38,55,91,.075)', action:'0 3px 8px rgba(105,108,255,.25)' }
  } },
  plugins: [require('daisyui')],
  daisyui: {
    prefix:'ui-', logs:false, base:false,
    themes:[{ estate:{
      primary:'#696cff','primary-content':'#ffffff',secondary:'#8592a3','secondary-content':'#ffffff',
      accent:'#5d87ff','accent-content':'#ffffff',neutral:'#2a3547','neutral-content':'#ffffff',
      'base-100':'#ffffff','base-200':'#f5f6fa','base-300':'#dce1e8','base-content':'#384551',
      info:'#03a9df','info-content':'#082e56',success:'#13b89e','success-content':'#073a35',
      warning:'#ffab00','warning-content':'#4c3100',error:'#ea5455','error-content':'#ffffff',
      '--rounded-box':'0.75rem','--rounded-btn':'0.425rem','--rounded-badge':'0.35rem',
      '--btn-focus-scale':'1','--btn-text-case':'none','--btn-border':'1px','--tab-radius':'0.4rem',
      '--animation-btn':'0.15s','--animation-input':'0.15s'
    }}]
  }
}
