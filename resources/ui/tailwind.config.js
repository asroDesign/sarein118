module.exports = {
  // These are component names, not Tailwind outline-style/text-decoration utilities.
  blocklist: ['outline', 'overline'],
  content: ['../views/estate/**/*.blade.php', '../js/Layouts/EstateAdminLayout.vue','../js/Pages/Dashboard.vue'],
  theme: { extend: {
    fontFamily: { sans: ['Estate','IRANSans-web','sans-serif'] },
    boxShadow: { sheet:'0 2px 10px rgba(38,55,91,.075)', action:'0 3px 8px rgba(105,108,255,.25)' }
  } },
  plugins: [require('daisyui')],
  daisyui: {
    prefix:'ui-', logs:false, base:false,
    themes:[{ estate:{
      primary:'#484bc6','primary-content':'#ffffff',secondary:'#8592a3','secondary-content':'#ffffff',
      accent:'#345ec2','accent-content':'#ffffff',neutral:'#2a3547','neutral-content':'#ffffff',
      'base-100':'#ffffff','base-200':'#f5f6fa','base-300':'#dce1e8','base-content':'#384551',
      info:'#03a9df','info-content':'#082e56',success:'#13b89e','success-content':'#073a35',
      warning:'#ffab00','warning-content':'#4c3100',error:'#ea5455','error-content':'#ffffff',
      '--rounded-box':'0.75rem','--rounded-btn':'0.425rem','--rounded-badge':'0.35rem',
      '--btn-focus-scale':'1','--btn-text-case':'none','--btn-border':'1px','--tab-radius':'0.4rem',
      '--animation-btn':'0.15s','--animation-input':'0.15s'
    }}, { 'estate-night': {
      'color-scheme':'dark', primary:'#a4adff','primary-content':'#10172c',secondary:'#94a6be','secondary-content':'#141c2a',
      accent:'#83caff','accent-content':'#14223a',neutral:'#ecf1ff','neutral-content':'#172035',
      'base-100':'#1b263e','base-200':'#10192b','base-300':'#364762','base-content':'#e2e9f7',
      info:'#7dd3fc',success:'#4ade80',warning:'#facc15',error:'#fda4af',
      '--rounded-box':'0.75rem','--rounded-btn':'0.425rem','--rounded-badge':'0.35rem','--btn-focus-scale':'1'
    }}]
  }
}
