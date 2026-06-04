/**
 * //==> CURRENT URL
 */
export const baseUrl = window.location.protocol + '//' +window.location.host+'/'


/**
 * //==> URL
 */
export const urlPathName = window.location.pathname
export const url = urlPathName.split('/')
export const urlHref = window.location.href
export const urlSearch = window.location.search
export const urlDecode = decodeURIComponent

/**
 * $_GET
 */
export const $_GET = urlSearch.substring(1).split('&').reduce((a, c) => {
 const [k,v]= c.split('=')
 a[urlDecode(k)] = urlDecode(v)
 return a
}, {})


/*
-------------------------------
* APPEND STYLE IN DOCUMENT
-------------------------------
*/
export const InjectStyles = (opt={}) => {
 const styles = opt.styles??''
 const name = opt.name??null

 if(styles&&name){
   //===>Default css
   const STYLE = styles.replace(/\n/g, '').replace(/\s{2,10}\./g, '.').replace(/:\s{1,10}/g, ':')
   const existStyleBlock = document.querySelector('style[data-modules]')
   const widgetName = name
   if(existStyleBlock) {
     const listWidgets = existStyleBlock.getAttribute('data-modules').split(' ')
     if(listWidgets.indexOf(widgetName)===-1) {
       existStyleBlock.insertAdjacentText('beforeend', STYLE)
       listWidgets.push(widgetName)
       existStyleBlock.setAttribute('data-modules', listWidgets.join(' '))
     }
     
   } else {
     const style = document.createElement('style')
     style.setAttribute('data-modules', widgetName)
     style.innerHTML = STYLE
     document.head.appendChild(style)
   }
 }
 
}




/**
 * 
 * @param {*} element 
 * @param {*} position 
 */

export const ScrollTo = (element, position) => {
 if(element) {
   const elemHeight = element.clientHeight
   const scrollH = element.scrollHeight
   const realTop = scrollH - elemHeight
   element.style.cssText = `
     scroll-behavior: smooth
   `
   if(typeof position ==='string'&&['top', 'bottom'].includes(position)) {
     if(position === 'top') {
       element.scrollTop = 0
     } else {
       element.scrollTop = realTop
     }
     
   } else
   if(typeof position ==='number') {
     element.scrollTop = position
   }
 }
}

/**
* 
* @param {*} elem 
* @returns 
*/
export const Siblings = elem => {
 const siblings = []
 if(!elem || !elem.parentNode) {
   return siblings
 }
 let sibling  = elem.parentNode.firstChild
 while (sibling) {
   if (sibling.nodeType === 1 && sibling !== elem) {
     siblings.push(sibling)
   }
   sibling = sibling.nextSibling
 }
 return siblings
}

/**
* 
* @param {*} opt 
*/
export const AlertMessage = (opt={}) => {
 const message = opt.message??'.....ALERT Msg.....'
 const className = opt.className??''
 const type = opt.type??'default' // default || success || warning || danger || infos
 const time = (opt.time)? opt.time: 5000
 let viewBox = document.querySelector('[data-id="view-box"]')??null

 if(viewBox) {
   viewBox.innerHTML = ''
 } else {
   const newViewBox = document.createElement('DIV')
   newViewBox.dataset.id = 'view-box'
   document.body.appendChild(newViewBox)
   viewBox = newViewBox
 }

 const id = 'alert-msg'
 const primaryClassName = 'mdl-alert-msg'
 let typeClassName = `${primaryClassName}--${type}`,
 bgColor, color

 InjectStyles({
   name:'alertMessage',
   styles: `
     [data-id="view-box"]{position: fixed;z-index: 99999;}
     .mdl-alert-msg {position:fixed;width: 100%;padding:4px; top: -50px;transition: top .3s linear;}
     .mdl-alert-msg--active{top:0;}
     .mdl-alert-msg__content{display:flex;align-items:center;justify-content: center;padding:8px;border-radius: 6px;margin-bottom: 6px;font-size: 0.75rem;box-shadow: 0 1px 4px 1px #3d3d3d5c;}
     .mdl-alert-msg__btn {position:absolute;top:6px;right:10px;}
   `
 })

 if(viewBox) {
   switch (type) {
     case 'success':
       bgColor = '#d4edda'
       color = '#155724'
       break
     case 'warning':
       bgColor = '#fff3cd'
       color = '#856404'
       break
     case 'error':
     case 'danger':
       bgColor = '#f8d7da'
       color = '#721c24'
       break
     case 'infos':
       bgColor = '#cce5ff'
       color = '#004085'
       break
     default:
       bgColor = '#818182'
       color = '#fff'
       break
   }
 
   //==>
   const ALERT =  document.createElement('div')
   ALERT.id = id
   ALERT.classList = `${primaryClassName} ${className} ${typeClassName}`
   ALERT.innerHTML = `
     <div class="${primaryClassName}__content" style="background-color:${bgColor};">
       <div class="${primaryClassName}__text" style="color:${color};">
         ${message}
       </div>
       <button class="${primaryClassName}__btn" data-action="close"><i class="icon-close"></i></button>
     </div>
   `
   //__
   const closeBtn = ALERT.querySelector('button[data-action="close"]')
   if(closeBtn) {
     closeBtn.addEventListener('click', e => {
       e.preventDefault()
       ALERT.classList.remove(`${primaryClassName}--active`)
     })
   }
 
   const existAlertMsg = document.getElementById(id)
   if(existAlertMsg)  {
     existAlertMsg.innerHTML = ''
     existAlertMsg.parentNode.replaceChild(ALERT, existAlertMsg)
   } else {
     viewBox.appendChild(ALERT)
   }
 
 
   setTimeout(() => {
     ALERT.classList.add(`${primaryClassName}--active`)
   }, 100)
 
   setTimeout(() => {
     ALERT.classList.remove(`${primaryClassName}--active`)
   }, time)
 }

 
}

/**
* 
* @param {*} num 
* @returns 
*/
export const formatFigures = num => (Number(num)>0&&Number(num)<10)?`0${num}`:num

export const formatter = Intl.NumberFormat('fr', {style: 'currency',currency: 'XOF'})
export const formatterNum = Intl.NumberFormat('fr')
export const wordPlural = (opt={}) => {
 const condition = opt.condition??null
 let qty = opt.qty??null
 const single = opt.single??null
 const plural = opt.plural??`${single}s`??null

 if((qty||qty===0)&&single) {
   let response
   if(condition) {
     response = plural??`${single}s`
   } else {
    qty = Number(qty)
     response = (qty===0||qty===1||qty===-1)?`${single}`:plural??`${single}s`
   }
   return response
 }
}
/**
* 
*/
// export const ControlConsoleAlert = () => {
//   const DEBUG = (urlHostName==='rechcompt.com')?false:true
//   if(!DEBUG){
//     if(!window.console) window.console = {}
//     const methods = ["log", "debug", "warn", "info"]
//     for(let i=0;i<methods.length;i++){
//       console[methods[i]] = function(){}
//     }
//   }
// }


/**
* 
* @param {*} ms 
* @returns 
*/
export const sleep = ms => {
return  new Promise(resolve => {
  setTimeout(()=> resolve(), ms)
})
}

/**
* 
*/
export const ScrollFixHeader = () => {

InjectStyles({
  name:'scrollFixHeader',
  styles: `
    .header--fixed {
      position: fixed;
      width: 100%;
      top: 0;
      left: 0;
      right:0;
      background-color: #fff;
      box-shadow: 0px 5px 5px #2a2a2a54;
      z-index:100;
    }
  `
})
const modificatorClassName = 'header--fixed'
const header = document.body.querySelector('header.header')
if(!header) return

const wScrollTop = window.scrollY
if(wScrollTop>90) header.classList.add(modificatorClassName)

document.addEventListener('scroll', () => {
  const wScrollTop = window.scrollY
  if(wScrollTop>90) {
    header.classList.add(modificatorClassName)
  } else {
    header.classList.remove(modificatorClassName)
  }
})
}

/**
* 
* @param {*} opt 
* @returns 
*/
export const EmptyDataAlert = (opt={}) => {
const message = opt.message??'Aucune information disponible'
const targetBlock = opt.targetBlock??null
const colSpan = opt.colSpan??null
const type = opt.type??'default' // danger || warning || success
let alertBlock = ''
const callBack = opt.callBack??null

InjectStyles({
  name:'EmptyDataAlert',
  styles: `
    .cpn-empty-data {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      padding: 20px 15px;
      margin:auto;
      text-align: center;
    }
    .cpn-empty-data--default{color:#383d41;background-color:#e2e3e5;border-color:#d6d8db;}
    .cpn-empty-data--danger {color:#721c24;background-color:#f8d7da;border-color:#f5c6cb;}
    .cpn-empty-data--infos {color: #004085;background-color: #cce5ff;border-color: #b8daff;}
    .cpn-empty-data--warning{color:#856404;background-color:#fff3cd;border-color:#ffeeba;}
    .cpn-empty-data--success{color:#155724;background-color:#d4edda;border-color:#c3e6cb;}
  `
})

let icon = ''
switch (type) {
  case 'danger':
    icon= opt.icon??'icon-rate-face-frown'
    break
  case 'warning':
    icon= opt.icon??'icon-rate-face-frown-second'
    break
  case 'success':
    icon= opt.icon??'icon-rate-face-frown-smile'
    break
} 

if(colSpan) {
  alertBlock = ` 
    <tr>
      <td colspan="${colSpan}">
        <div class="cpn-empty-data cpn-empty-data--${type}">
          <i class="${icon}"></i>
          ${message}
        </div>
      </td>
    </tr>
  `
} else {
  alertBlock = `
    <div class="cpn-empty-data cpn-empty-data--${type}">
      <i class="${icon}"></i>
      ${message}
    </div>
  `
}
if(targetBlock) {
  targetBlock.innerHTML = alertBlock
  if(callBack) callBack({targetBlock})
} else {
  return alertBlock
}


}



/**
* 
* @param {*} opt 
*/
export const loadingProcess = (opt={}) => {
const targetId = opt.id??null
const colSpan = opt.colSpan??null
const loadIconPath = `${baseUrl}assets/images/svg/loading/icon-loading.svg`
const imgSize = opt.imgSize??null
//console.log('targetId', targetId)
if(targetId) {
  
  InjectStyles({
    name:'loading',
    styles: `
     .cpn-loading-box {
       display: flex;
       flex-direction: column;
       width: 100%;
     }

     .cpn-loading {
       display: flex;
       align-items: center;
       justify-content: center;
       width: 100%;
       margin: auto;
     }
    `
  })
  const block = document.getElementById(targetId)
  //console.log('targetId', targetId, block)
  if(block) {
   block.classList.add('cpn-loading-box')
    const content = colSpan? `
      <tr>
        <td colspan="${colSpan}">
          <div class="cpn-loading" data-name="loading"><img src="${loadIconPath}" class="cpn-loading__img" ${imgSize?`width="${imgSize}"`:''} alt="loading-img"> Loading...</div>
        </td>
      </tr>
    `: `
    <div class="cpn-loading" data-name="loading"><img src="${loadIconPath}" class="cpn-loading__img" ${imgSize?`width="${imgSize}"`:''} alt="loading-img"> Loading...</div>
    `
    block.innerHTML = content

    setTimeout(() => {
      const notLoadingPage = block.querySelector('[data-name="loading"]')
      if(notLoadingPage) {
        const replaceMsg = EmptyDataAlert({
          targetBlock: notLoadingPage,
          message: 'La page prend du temps à se charger, veuillez actualiser ou patientent encors un moment.',
          type: 'warning'

        })
        notLoadingPage.parentNode.replaceChild(replaceMsg, notLoadingPage)
      }
    }, 35000)
  }
}

}

/**
* 
* @param {*} qty 
* @param {*} opt 
* @returns 
*/
export const qtyUi = (qty=0, opt={}) => {
const min = opt.min??0
const changeCallBack = opt.changeCallBack??null
const custumClassName = opt.className??''
const className = 'ui-qty'

InjectStyles({
  name:'ui-qty',
  styles: `
    .ui-qty {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 85px;
      border: solid 1px #ddd;
      border-radius:4px;
    }
    .ui-qty__btn {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 33.33%;
      height: 20px;
      font-size: 1.1rem;
      position: relative;
    }
    .ui-qty__btn::before,
    .ui-qty__btn::after {
      content: "";
      position: absolute;
      display: inline-block;
      width: 12px;
      height: 2px;
      background-color: #ddd;
      top: calc(50% - 1px);
      left: calc(50% - 6px);
    }
    .ui-qty__btn[data-action="decr"]::after {
      display:none;
    }
    .ui-qty__btn[data-action="inscr"]::before {
      transform: rotate(90deg);
    }
    .ui-qty__btn[data-action="decr"] {
      border-right: solid 1px #ddd;
    }
    .ui-qty__btn[data-action="inscr"] {
      border-left: solid 1px #ddd;
    }
    
    .ui-qty__field {
      width: 33.33%; !important;
      height: 20px !important;
      padding: 6px;
      border-radius: 0;
      border: none;
      text-align: center;
      font-size:0.8rem;
    }
  `
})

const box = document.createElement('div')
box.classList  = `${className} ${custumClassName}`
box.innerHTML = `
  <button class="${className}__btn" data-action="decr"></button>
  <input type="number" value="${qty}" name="qty" class="${className}__field">
  <button class="${className}__btn" data-action="inscr"></button>
`
const field = box.querySelector('input[name="qty"]')
if(!field) return
const EVENTS = ['change', 'keyup', 'blur']
EVENTS.forEach(event => {
  console.log('event ', event, field)
  field.addEventListener(event, e => {
    e.preventDefault()
    const value = field.value
    if(changeCallBack) changeCallBack({field, value})
  })
})
const allBtn = box.querySelectorAll('button[data-action]')
if(allBtn) {
  allBtn.forEach(btn => {
    //=> action 
    btn.addEventListener('click', e => {
      e.preventDefault()
      let currentValue = Number(field.value)
      const value = (btn.getAttribute('data-action')==='inscr')?currentValue+1:((currentValue===min)?currentValue:currentValue-1)
      field.value = value
      const onchange = new Event('change')
      field.dispatchEvent(onchange)
     // if(changeCallBack) changeCallBack({field, value})
    })
  })
}
min

return box
}

/*
---------------------------------------------
* Date
----------------------------------------------
*/
export const showDate = (Date) => {
const dateTime = Date.split(' ')
const date = dateTime[0].split('-')
const time = dateTime[1]

return {
  full: `Le ${date[2]}/${date[1]}/${date[0]} à ${time.substring(0, 5)}`,
  date: `${date[2]}/${date[1]}/${date[0]}`,
  time: `${time.substring(0, 5)}`
}
}


/*
---------------------------------------------
* Download
----------------------------------------------
*/
export const DropdownFile = (fileName, filePath) => {
const element = document.createElement('a')
element.setAttribute('href', filePath)
element.setAttribute('download', fileName)
document.body.appendChild(element)
element.click()
element.remove()
}

/*
-------------------------------
* Status
-------------------------------
*/
export const statusTag = (opt={}) => {
const status = (opt.status)? opt.status:0
const mode = (opt.mode)? opt.mode:'order'
const label = (opt.label)? opt.label:null
//const modeType = (opt.modeType)? opt.modeType:'+'
const option = {}

InjectStyles({
  name:'statusTag',
  styles: `
    .ui-status {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      max-width: 100px;
      min-width: 66px;
      padding: 3px 8px;
      border-radius: 4px;
      font-size: 0.75rem;
      color: #fff;
    }
  `
})

switch (status) {
  case 4:
    option.order = {
      text:label??'Bloqué',
      bgColor:'#ff1212',
      boderColor: '#ff1212',
      color: '#fff'
    }

    option.user = {
      text:label??'Bloqué',
      bgColor:'#ff1212',
      boderColor: '#ff1212',
      color: '#fff'
    }

    option.text = {
      text:label??'',
      bgColor:'transparent',
      boderColor: '#ff1212',
      color: '#fff'
    }
    break

  case 3:
    option.order = {
      text:label??'Déja livré',
      bgColor:'#d07a7a',
      boderColor: '#d07a7a',
      color: '#fff'
    }

    option.user = {
      text:label??'Bloqué',
      bgColor:'#d07a7a',
      boderColor: '#d07a7a',
      color: '#fff'
    }
    option.text = {
      text:label??'',
      bgColor:'transparent',
      boderColor: '#d07a7a',
      color: '#fff'
    }
    break

  case 2:
    option.order = {
      text:label??'Traitée',
      bgColor:'#00aa4d',
      boderColor: '#00aa4d',
      color: '#fff'
    }

    option.user = {
      text:label??'Actif',
      bgColor:'#198754',
      boderColor: '#198754',
      color: '#fff'
    }
    option.text = {
      text:label??'',
      bgColor:'transparent',
      boderColor: '#198754',
      color: '#fff'
    }
    break

  case 1:
    option.order = {
      text:label??'En attente',
      bgColor:'#ffae00',
      boderColor: '#ffae00',
      color: '#fff'
    }

    option.user = {
      text:label??'Email non confirmé',
      bgColor:'#ffae00',
      boderColor: '#ffae00',
      color: '#fff'
    }
    option.text = {
      text:label??'',
      bgColor:'transparent',
      boderColor: '#ffae00',
      color: '#fff'
    }
    
    break

  case 0:
    option.order = {
      text:label??'Supprimé',
      bgColor:'#ff0000',
      boderColor: '#ff0000',
      color: '#fff'
    },

    option.user = {
      text:label??'Suprimé...',
      bgColor:'#ff0000',
      boderColor: '#ff0000',
      color: '#fff'
    }
    option.text = {
      text:label??'',
      bgColor:'transparent',
      boderColor: '#ff0000',
      color: '#fff'
    }
    break
  default:
    option.order = {
      text:label??'Non défini',
      bgColor:'#cecece',
      boderColor: '#90ace1',
      color: '#fff'
    },

    option.user = {
      text:label??'Non défini',
      bgColor:'#cecece',
      boderColor: '#90ace1',
      color: '#fff'
    }
    option.text = {
      text:label??'',
      bgColor:'transparent',
      boderColor: '#90ace1',
      color: '#90ace1'
    }
    break
}

return `<span class="ui-status" style="background-color:${option[mode].bgColor};border:solid 1px ${option[mode].boderColor};color:${option[mode].color};" mode="${mode}">${option[mode].text}</span>`
}

/*
-------------------------------
* statusUI
-------------------------------
*/
export const statusUI = (opt={}) => {
const type = opt.type??'round' // round || text
const status = opt.status??'default' // default || warning || danger || info || success
const text = opt.text??''
const width = opt.width??null
const format = opt.format??'default' // small || default || big
//console.log()
let bg = opt.bg??null
let color = opt.color??null
//console.log('status', status)
switch (status) {
  case 'success':
    bg = '#17b908'
    break
  case 'warning':
    bg = '#f0a61c'
    color = '#5d5555'
    break
  case 'danger':
  case 'error':
    bg = '#ff0000'
    break
  case 'infos':
  case 'info':
    bg = '#0671c9'
    break
  default:
    bg = '#f0f0f0' //#e9e9e9  /#e8e8e8
    break
    
}
const bgColor = bg
InjectStyles({
 name:'statusUI',
 styles: `

  .app-status-round {
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 100%;
    background-color:${bg??'#ddd'} ;
  }

  .app-status {
    width: 130px;
    height: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
  }

  .app-status.ui-status--success {
    color: #245c1f;
  }
  
  .app-status.ui-status--danger ,
  .app-status.ui-status--error {
    color: #fff;
  }
  .app-status.ui-status--warning {
    color: #815c17;
  }
  .app-status.ui-status--infos {
    color: #1095ff;
  }

  .app-status.ui-status--small {
    width: 90px;
    height: 20px;
    font-size: 0.65rem;
    border-radius: 4px;
  }
 `
})



return `
  <span class="app-status${(type==='round')?`-${type}`:''} ui-status--${status}  ui-status--${format}" style="background-color:${bg}; ${width?`width:${width};`:''}">
    ${text}
  </span>`
}

// export const cripto = (elem, opt={}) => {
//   if(!elem) return
//   const criptoSize = opt.size??12
//   const elemString = elem.toString()
//   const elemSize = elemString.length
//   const reverseElem = elemString.reverse()
// }

/*
-------------------------------
* Windows printer
-------------------------------
*/
export const WindowPrinter = (opt={}) => {
const styles = opt.styles??''
const body = opt.body??''
const width = opt.width??'300px'
const callBack = opt.callBack??null
const isInvoice = opt.isInvoice??false

const iframStyle = `
  <style>
    @page {size: auto;margin: 0;}
    @print{@page :footer {display: none}@page:header{display: none}}
    @media print {
      @page {margin-top: 0;margin-bottom: 0;}
      * {-webkit-print-color-adjust: exact;    box-sizing: border-box;      }
      .cpn-paper{width:${width}; margin: 0 auto;}
      ${isInvoice?`
         body {padding-top: 72px;padding-bottom: 72px ;}
        .cpn-invoice{width:100%;max-width:300px;margin: 0 auto;border:solid 1px #ddd;padding:8px 8px;/*background-image: url("./../../assets/images/svg/wine-bottle.svg");*/background-position:center;background-size: 150px auto;background-repeat: no-repeat;}
        .cpn-invoice__header{text-align:center;font-family:"Exo-Medium", sans-serif;font-size:0.9rem;}
        .cpn-invoice__title{font-size:1.5rem;font-family:"Roboto-Bold", sans-serif;margin:0 0 5px;}
        .cpn-invoice__body{padding-top:20px;}
        .cpn-invoice__table {border-collapse: collapse;}
        .cpn-invoice__table thead tr th{border-bottom:solid 1px #000;padding:4px 2.5px;}
        .cpn-invoice__table tr td{border-bottom:solid 1px #e6e6e6;padding:4px 2.5px;}
        .cpn-invoice__total {background-color:#dedede;text-align:center;padding:10px 5px;}
        .cpn-invoice__footer{padding-top:10px;}
        .cpn-invoice__footer-total {border-top:solid 1px #a2a2a2;border-bottom:solid 1px #a2a2a2;text-align:center;padding:10px 5px;}
        .cpn-invoice__footer-greeting{text-align:center;}
        .cpn-invoice__footer-cancel-message{paddind: 6px 6px; border: dashed 1px #454545;color:#454545;text-align:center;margin-bottom:10px;}
        .cpn-invoice__selling-price{display:block;text-align:center;margin-bottom:5px;color:#aeaea6;position:relative;}
      `:''}
      
      ${styles}
    }
  </style>
`

const iframe = document.createElement('iframe')
iframe.id ='print-iframe'
iframe.name = 'printIframe'
iframe.width = '0'
iframe.height = '0'
iframe.src = 'about:blank'
document.body.appendChild(iframe)
const ifrDoc = iframe.contentDocument

if(typeof body === 'object') {
   ifrDoc.body.appendChild(body)
 } else {
   body instanceof Element ?  ifrDoc.body.appendChild(body) : ifrDoc.body.innerHTML =  body
 }
 ifrDoc.body.insertAdjacentHTML('afterend', iframStyle)

//  ifrDoc.body.innerHTML = `
//    <div class="cpn-paper">${body}</div>
//  ${iframStyle}
// `
if(callBack) callBack(ifrDoc)
iframe.contentWindow.focus()
iframe.contentWindow.print()
iframe.contentWindow.close()
}


/*
-------------------------------
* TABS
-------------------------------
*/
export const ControlTabs = (opt={}) => {
 const selector = opt.selector??document.body
 const allTabs = selector.querySelectorAll('[data-tabs]')
 if(allTabs) {
   InjectStyles({
     name:'tabs',
     styles: `
       [data-tabs-box-name] {
         display:none
       }
       [data-tabs-box-name].selected {
         display:block
       }
     `
   })

   allTabs.forEach(item => {
     const allNavElem = item.querySelectorAll('[data-tabs-target]')
     const allContentElem = Array.from(item.querySelectorAll('[data-tabs-box-name]'))
     if(allNavElem&&allContentElem) {
       allNavElem.forEach(btn => {
         btn.addEventListener('click', e => {
           e.preventDefault
           allNavElem.forEach(_item => _item.classList.remove('selected'))
           btn.classList.add('selected')
           const _selector = btn.dataset.tabsTarget
           allContentElem.forEach(_item => _item.classList.remove('selected'))
           const selectedBlock = allContentElem.find(_item => _item?.dataset?.tabsBoxName===_selector)??null
           if(selectedBlock) {
             selectedBlock.classList.add('selected')
           }
         })
       })
     }
   })
 }
 // $('body').on('click', '[data-tabs-nav-item]', function(e) {
 //   e.preventDefault()
 //   const btn = $(this)
 //   const itemTarget = btn.data('tabs-nav-item')

 //   if(itemTarget) {
 //     btn.addClass('active').siblings('[data-tabs-nav-item]').removeClass('active')
 //     $('body').find(`#${itemTarget}`).addClass('active').siblings('[data-tabs-body]').removeClass('active')
 //   }
 // })
}



/*
-------------------------------
* Accordion
-------------------------------
*/
export const Accordion = (opt={}) => {
 const section = opt.section??document.body
 const allAccordion = opt.targetAccordion?? section.querySelectorAll('[data-accordion="true"]')
 if(allAccordion) {
   InjectStyles({
     name:'Accordion',
     styles: `
     .cpn-accordion {}
     .ui-pagination__table tbody tr td.cpn-accordion__item {  padding: 0;}
     .cpn-accordion__item-label {  padding: 8px 50px 8px 8px;  cursor: pointer;}
     .ui-pagination__table tbody tr td.cpn-accordion__item .cpn-accordion__item-label {  /* padding: 16px 60px 16px 18px; */}
     .cpn-accordion__item-label--active::before {transform: rotate(180deg);}
     .cpn-accordion__item-label::before {content: "";  position: absolute;  width: 16px;  height: 16px;  background-color: #000;  -webkit-mask-image: url('./../../assets/images/svg/icon-arrow-bottom.svg');  -webkit-mask-size: 16px 16px;  -webkit-mask-repeat: no-repeat ;  -webkit-mask-position: center;  right: 8px;  top: calc(50% - 8px);  transition: transform .3s linear;}
     .cpn-accordion__item-content {padding: 0 10px;background-color:#f7fdff;max-height: 0; min-height:0;transition: all .3s linear;margin: 0;overflow: auto;}
     .cpn-accordion__item-content::-webkit-scrollbar {width: 6px;height: 6px;}
     .cpn-accordion__item-content::-webkit-scrollbar-thumb {width: 30%;height: 6px;background-color: #A8AAB1 !important;outline: none;border-radius: 6px;}
     .cpn-accordion__item-content::-webkit-scrollbar-track {background-color: transparent;}
     .cpn-accordion__item-content::-webkit-scrollbar-track-piece {width: 6px;background-color: #c6cada !important;border-radius: 5px;box-shadow: none;border: none;}
     .cpn-accordion__item-label--active {background-color: #41545d;}
     .cpn-accordion__item-label--active + dd.cpn-accordion__item-content {/*padding: 10px;*/max-height: 900px;min-height: 50px;border: solid 1px #d2d9dc;padding: 10px 10px;}
     .cpn-accordion__item-label--active + dd.cpn-accordion__item-content .cpn-wrap-table {max-height: 800px;}
     .cpn-accordion-head {display: flex;align-items: center;}
     .cpn-accordion-head__col {width: 33.33%;padding: 8px 10px;}
     .cpn-accordion-head__item-label {font-size: 0.8rem;line-height: 0.9rem;font-family: "Inter-Medium", sans-serif;color: #06407f;}
     .cpn-accordion-head__item-value {font-size: 0.7rem;line-height: 0.7rem;color: #050505;}
     .cpn-accordion-head__col-text {font-size: 0.75rem;line-height: 0.8rem;color: #050505;}

     .cpn-accordion__item-label--active .cpn-accordion-head__item-label {color: #ffffff;}
     .cpn-accordion__item-label--active .cpn-accordion-head__item-value {color: #cbc6c6;}
     .cpn-accordion__item-label--active .cpn-accordion-head__col-text {color: #c9f2ed;}

     .ui-pagination__table tbody .cpn-accordion__item-content tr:nth-child(even) {background-color: #f1f8fa;}
     .cpn-card[data-accordion="true"] {padding-bottom:60px;}
     `
   })
   const eventClick = e => {
     e.preventDefault
     const $this = e.target
     const elem = e.currentTarget
     elem.classList.toggle('cpn-accordion__item-label--active')
   }
   setTimeout(() => {
     allAccordion.forEach(accordion => {
       const allDt = accordion.querySelectorAll('dt')
       if(allDt) {
         allDt.forEach(item => {
           item.addEventListener('click', eventClick)
         })
       }
     })
   }, 200)
 }
}

/*
-------------------------------
* GENERAT RANDOM CODE
-------------------------------
*/
export const GenerateRandomCode = (length, opt={}) => {
 const withLowerCase = opt?.withLowerCase??true
 const withUpperCase = opt?.withUpperCase??true
 const withNumber = opt?.withNumber??true
 const custumCharacters = opt?.custumCharacters??null
 let result = ''
 const LowerCaseList = 'bcdefghijklmnopqrstuvwxyz'
 const UpperCaseList = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'
 const numberList = '0123456789'
 const characters = custumCharacters??`${withLowerCase?LowerCaseList:''}${withUpperCase?UpperCaseList:''}${withNumber?numberList:''}`

 if(length>=1&&characters?.length>=6) {
   const charactersLength = characters.length
   for (let i = 0; i < length; i++) {
     result += characters.charAt(Math.floor(Math.random() * charactersLength))
   }
 }
 return result
}

/*
-------------------------------
* DATE
-------------------------------
*/
export const getDATE = (opt={}) => {
  const iso = opt?.iso??null
 let date = opt.date?new Date(opt.date):new Date()
//  if(iso) {
//   date = new Date(date.toLocaleString('en-US', { timeZone: 'America/New_York' }))
//   console.log(date, date.toLocaleString('en-US', { timeZone: 'America/New_York' }))
//  }
 const timestamp = date.getTime()

 let day = date.getDate()
 let month = date.getMonth()+1
 const year = date.getFullYear()
 let hours = date.getHours()
 let minutes = date.getMinutes()
 let secondes = date.getSeconds()
 let millisecond = date.getMilliseconds()

 let _lastDayOfMonth = new Date(year, month, 0)
 let _lastMonthYear = _lastDayOfMonth.getFullYear()
 let _lastMonth = _lastDayOfMonth.getMonth()+1
 let _lastMonthDay = _lastDayOfMonth.getDate()

 if(month<10) month = `0${month}`
 if(day<10) day = `0${day}`
 if(hours<10) hours = `0${hours}`
 if(minutes<10) minutes = `0${minutes}`
 if(secondes<10) secondes = `0${secondes}`
 if(millisecond<10) millisecond = `0${millisecond}`

 const today = `${year}-${month}-${day}`
 const time = `${hours}:${minutes}:${secondes}`
 const fullDate = `${today} ${time}`

 return {
  date,
  timestamp,
  day,
  month,
  year,
  hours,
  minutes,
  secondes,
  millisecond,
  today,
  time,
  fullDate,
  lastDayOfMonth: `${_lastDayOfMonth.getFullYear()}-${(_lastMonth>10)?_lastMonth:`0${_lastMonth}`}-${(_lastMonthDay>10)?_lastMonthDay:`0${_lastMonthDay}`}`
 }
}

export const compareDates = (d1, d2=new Date()) => {
 const date1 = new Date(d1)
 const date2 = new Date(d2)
 const mlsdDate1 = date1.getTime()
 const mlsdDate2 = date2.getTime()

 const millisecondsDiff = mlsdDate2 - mlsdDate1
 const secondesDiff = Math.floor(millisecondsDiff/1000)
 const hoursDiff =  Math.floor(millisecondsDiff/(1000*60*60))
 const minutesDiff =  Math.floor(secondesDiff/60)
 const daysDiff =  Math.floor(millisecondsDiff/(1000*60*60*24))
 const weeksDiff =  Math.floor(daysDiff/7)
 const _monthDiff = date2.getMonth() - date1.getMonth()
 const yearDiff = date2.getFullYear() - date1.getFullYear()
 const  monthDiff =  _monthDiff+yearDiff*12

 return {
   date_1: {
     milliseconds:  mlsdDate1,
     month: date2.getMonth()+1,
     fullYear: date2.getFullYear(),
     year: date2.getYear(),
   },
   date_2: {
     milliseconds:  mlsdDate2,
     month: date2.getMonth()+1,
     fullYear: date1.getFullYear(),
     year: date1.getYear(),
   },
   years: yearDiff,
   months: _monthDiff,
   // weeks: 0,
   // days: 0,
   // hours: 0,
   // times: 0,
   // secondes: 0,
   //milliseconds: diff,
   diff: {
     years: yearDiff,
     months: monthDiff,
     weeks: weeksDiff,
     days: daysDiff,
     hours: hoursDiff,
     minutes: minutesDiff,
     secondes: secondesDiff,
     milliseconds:millisecondsDiff
   }
 }
}

export const getIsoCurrentDateTime = (iso) => {
  let hoursDiff = 0
  switch(iso) {
    case 'RU':
       hoursDiff = 3
    break
    case 'FR':
       hoursDiff = 2
    break
    case 'BJ':
       hoursDiff = 1
    break
  }
  const formatNum = (num) => (num<10)?`0${num}`:num

  const d = new Date()
  const local = d.getTime()
  const utc = local + (d.getTimezoneOffset() * 60000)
  const reelIsoTime = utc + ((hoursDiff*60)*60000)
  
  const isoDate = new Date(reelIsoTime)
  return {
    time: reelIsoTime,
    isoDate: isoDate,
    timeZoneOffset: d.getTimezoneOffset(),
    date: isoDate.getDate(),
    month: isoDate.getMonth()+1,
    year: isoDate.getFullYear(),
    hours: isoDate.getHours(),
    minutes: isoDate.getMinutes(),
    seconds: isoDate.getSeconds(),
    fullDate: `${isoDate.getFullYear()}-${formatNum(isoDate.getMonth()+1)}-${formatNum(isoDate.getDate())} ${formatNum(isoDate.getHours())}:${formatNum(isoDate.getMinutes())}:${formatNum(isoDate.getSeconds())}`
  }
}
/*
-------------------------------
* JQUERY MASK
-------------------------------
*/
export const InputMask = (opt={}) => {
  const section = opt.section??$('body')
  const list = section?section.find('input[data-mask]'):null

  if(list) {
    list.each(function(){
      const field = $(this)
      const fieldTypeMask  = field.data('mask')
      if(fieldTypeMask) {
        const typeMask = fieldTypeMask => {
          switch (fieldTypeMask) {
            case 'date':
              return {
                mask: '0000-00-00',
                placeholder: '____/__/__'
              }
              break;
            case 'time':
              return {
                mask: '00:00:00',
                placeholder: '__:__:__'
              }
              break;
            case 'date_time':
              return {
                mask: '00:00:00',
                placeholder: '__/__/____ __:__:__'
              }
              break;
            default:
              return {
                mask: '+(200) 00-00-00-00',
                placeholder: '+(2__) __-__-__-__'
              }
              break;
          }
        }
        const fieldMaskData = typeMask(fieldTypeMask)
        field.mask(fieldMaskData.mask, {placeholder: fieldMaskData.placeholder})
      }
    })
  }
}
