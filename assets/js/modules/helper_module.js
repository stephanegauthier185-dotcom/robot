import { AppFetch, FormControlSubmit } from './form_module.js'
import { AlertMessage, baseUrl, InjectStyles, urlHref } from './global_module.js'
import MODAL from '../ui/modal.js'

const apiBaseUrl = baseUrl

/**
 * 
 * @param {*} opt 
 */
export const AlertModal = (opt={}) => {
  const title = opt.title??'Changement de statut'
  const subtitle = opt.subtitle??'Êtes vous sûr de vouloir continuer?'
  const alertMessage = opt.alertMessage??null
  const callBack = opt.callBack??null
  const className = opt.className??null
  const description = opt.description??false
  let modal

  if(title&&subtitle&&callBack) {
    InjectStyles({
      name:'AlertModal',
      styles: `
        .cpn-alert-change-status {
          text-align: center;
          padding-top: 25px;
        }
        .cpn-alert-change-status__title {
          text-align: center;
          font-size: 1.5rem;
          line-height: 1.5rem;
          color: #ffa500;
          margin-bottom: 15px;
          font-family: "Exo-Bold", sans-serif;
        }
        .cpn-alert-change-status__title >i {
          min-width: 30px;
          min-height: 25px;
          -webkit-mask-size: 30px 30px;
          background-color: #e30d0d;
        }
        .cpn-alert-change-status__text {
          font-size: 1rem;
          font-family: "Exo-Medium", sans-serif;
          color: #363636;
          line-height: 1.2rem;
          margin-bottom: 20px;
        }
        .cpn-alert-change-status__text--mark {color: #41666b;}
        .cpn-alert-change-status__text .cpn-form-row__label {
          padding-top: 10px;
          display: block;
          color: #817d7d;
          text-align:left;
        }
        .cpn-form-row__label-required {
          color: #ff0000;
        }
        .wdg-modal--alert textarea.cpn-field {
          min-height: 90px;
          border: 1px solid #959595 !important;
        }
      `
    })

    const modalContent = () => {
      const modalContent = document.createDocumentFragment()
      const formIdName = 'form-validate-action'
      const btnText = description?'Executer':'oui'

      //=> MODAL BODY
      const modalBody = document.createElement('div')
      modalBody.className = 'wdg-modal__body wdg-modal__body--full'
      modalBody.innerHTML = `
        <form method="post" id="${formIdName}" class="cpn-form">
          <div class="cpn-alert-change-status">
            <div class="cpn-alert-change-status__title">
              <i class="icon-alert"></i> Attention - ${title}
            </div>
            <div class="cpn-alert-change-status__body">
              <div class="cpn-alert-change-status__text">
                ${alertMessage?`<span class="cpn-alert-change-status__text-alert">${alertMessage}</span>`:''}
                ${description?'<label class="cpn-form-row__label">Motif<span class="cpn-form-row__label-required">*</span> </label>':''}
                ${description?'<div class="cpn-form-row"><textarea class="cpn-field" name="description" required></textarea></div>':`<span class="cpn-alert-change-status__text-content">${subtitle}</span>`}
              </div>
              <div class="cpn-form__bottom js-control-actions">
                <button class="cpn-btn cpn-btn--red" data-action="cancel">Annuler</button>
                <button class="cpn-btn" name="submit" data-action="submit" data-text="${btnText}">${btnText}</button>
              </div>
            </div>
          </div>
        </form>
      `
      modalContent.appendChild(modalBody)

      const form = modalContent.querySelector(`form#${formIdName}`)
      if(form) {
        const submitBtn = form.querySelector('button[data-action="submit"]')
        const cancelBtn = form.querySelector('button[data-action="cancel"]')

        if(submitBtn) FormControlSubmit({form, btn:submitBtn, submitCallBack:callBack})

        if(cancelBtn) {
          cancelBtn.addEventListener('click', e => {
            e.preventDefault()
            modal.close()
          })
        }
        
      }
      return modalContent
    }

    modal = new MODAL({
      id:'modalValidateAction',
      className: `wdg-modal--alert ${className?`wdg-modal--${className}`:'wdg-modal--default'}`,
      modalContent: modalContent(),
      width: '550px'
    })

    return {
      modal
    }
  }

}


/**
 * 
 * @param {*} opt 
 */
export const selectOptions = (opt={}) =>  {
  const data = opt.data??[]
  //const disabledList = opt.disabledList??[]
  const selectedList = opt.selectedList??[]
  const customId = opt.customId??null
  const customName = opt.customName??null
  const customSeparator = opt.customSeparator??' '
  const customSecondName = opt.customSecondName??null
  const tagKey = opt.tagKey??null
  const customStatus = opt.customStatus??null
  const neutralOption = opt.neutralOption??true

  const keyName = (customName)?customName:'name'
  console.log('data ++==>', opt, customId, customName, customSecondName, customStatus, tagKey, Array.isArray(customName))
  if(data && data.length>1) {
    data.sort((a, b)=> {
      if(tagKey&&Array.isArray(customName)) {
        return a[tagKey].localeCompare(b[tagKey], 'fr')
      } else {
        return a[keyName].localeCompare(b[keyName], 'fr')
      }
    }) 
  }

  let optionsList = neutralOption?'<option value="">--Choisir--</option>':''
  
  data?  data.filter(item => Number((customStatus?item[customStatus]:null)??item.status)===2).forEach(item => {
    //console.log('item', item)
    const value = ((customId)?item[customId]:null)??(item.id??'')
    const selected = (selectedList?.length>0&&selectedList.indexOf(value)>-1)?'selected':''
    //console.log('data-opt-1', value, selected)
    optionsList += `
      <option value="${value}" ${selected}>
        ${((customName)?item[customName]:null)??(item.name??'Option par defaut')} ${customSecondName?item[customSecondName]:''}
      </option>`
  }):''
  //console.log('optionsList>>', optionsList)
  return optionsList
}


/**
 * 
 * @param {*} opt 
 */
export const statusSwitchBtn = (opt={}) => {
  const btn = opt.btn??null
  const table = opt.table??null
  const id = opt.id??null
  const madeById = opt.madeById??null
  const warningModal = opt.warningModal??true
  const refresh = opt.refresh??false
  const attribute = opt.attribute??''
  const element = opt.elem??'Element'
  const title = opt.title??'Changement de statut.'
  

  if(btn) {
    const newStatus = btn.classList.contains('active')?1:2
    let action, color, alertMsgType, successAlertMsg

    switch (newStatus) {
      case 1:
        action = 'Désactiver'
        color = '#ff1212'
        alertMsgType = 'danger'
        successAlertMsg = `<strong>${element}</strong> désactivé(e)!`
        break
      case 2:
        action = 'Activer'
        color = '#397242'
        alertMsgType = 'success'
        successAlertMsg = `<strong>${element}</strong> activé(e)!`
        break
    }

    const callBack = (opt) => {
      if(table&&id&&newStatus&&madeById) {
        const formData = new FormData()
        formData.append('table', table)
        formData.append('id', id)
        formData.append('newStatus', newStatus)
        formData.append('userId', madeById)
        const modal = (opt&&opt.modal)? opt.modal:null
        AppFetch(`${apiBaseUrl}_api/core/change_status`, {
          method: 'POST',
          body: formData
        }).then(response => {
          if(response) {
            if(response.status==='success') {
              if(modal) {
                modal.close()
              }
              AlertMessage({
                message: successAlertMsg,
                type: alertMsgType
              })
              //
              if(newStatus===1) {
                btn.classList.remove('active')
              } else {
                btn.classList.add('active')
              }

              if(refresh) {
                setTimeout(() => {
                  window.location.href = urlHref
                }, 2000)
              }
            }
          }
        })
      }
    }

    if(warningModal) {
      AlertModal({
        title: title,
        subtitle: `Êtes vous sûr de vouloir <mark style="color:${color};">${action}</mark> ${attribute} <mark>${element}</mark>`,
        className: 'warning',
        callBack
      })
    } else {
      callBack()
    }
      
  }
}

export const statusUI = (opt={}) => {
  const type = opt.type??'round' // round || text
  const status = opt.status??'default' // default || warning || danger || info || success
  const text = opt.text??''
  let bg = opt.bg??''

  switch (status) {
    case 'success':
      bg = '#17b908'
      break
    case 'warning':
      bg = '#f0a61c'
      break
    case 'danger':
      bg = '#ff0000'
      break
    case 'info':
      bg = '#0671c9'
      break
    default:
      bg = '#b4b4b4'
      break

  }

  return `<span class="app-status${(type==='round')?`-${type}`:''} app-status--${status}" style="background-color:${bg}">${text}</span>`
}


export const alertTone = () => {
  const id = 'alertTone'
  const audio = document.createElement('audio')
  audio.style.display = 'none'
  audio.id = id
  audio.src = `${baseUrl}assets/audios/tones/tone-1.wav`
  //=> verify exist
  const existAudio = document.body.querySelector(`audio#${id}`)
  if(existAudio) {
    existAudio.parentNode.replaceChild(audio, existAudio)
  } else {
    document.body.appendChild(audio)
  }
  navigator.mediaDevices.getUserMedia({video: false, audio: true}).then(()=>audio.play())
}

/**
 * 
 * @param {*} opt 
 * @returns 
 */
export const selector = async (opt={}) => {
  const table = opt.table??null
  const where = opt.where??null
  const onlyOne = opt.onlyOne??false
  if(!table) return
  const formData = new FormData()
  formData.append('table', table)
  formData.append('where', JSON.stringify(where))
  const results = await AppFetch(`${baseUrl}_api/app/getData`, {
    method: 'POST',
    body: formData
  })

  if(results?.status==='success') {
    if(onlyOne) return results?.data[0]??null
    return results?.data??null
  } else {
    return results?.message??null
  }
  
  
}