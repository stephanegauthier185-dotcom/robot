/*
-------------------------------
* FETCH
-------------------------------
*/
// export const  AppFetch = async (url, options=null) => {

//   let result = null
//   try {
//     const response =  await fetch(url, (options)? options:{method: 'GET'})
//     console.log('response', response, )
//     // if(response.ok) {        
//     //   if([204].includes(response.status)) {
//     //     result = null
//     //   } else {
//     //     result = response.json()??null
//     //   }
//     // }
//     result = response.json()??null
//     return result
//   } catch (e) {
//     console.error(e)
//     return e
//   }
// }

export const  AppFetch = async (url, options=null) => {
  try {
    return await fetch(url, (options)? options:{method: 'GET'})
    .then(response => response.json())
  } catch (e) {
    console.error(e)
    return e
  }
}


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

//====>>> Default
InjectStyles({
  name:'form',
  styles: `
    button:disabled,button[disabled] {pointer-event:none;}
    .ui-x{display: flex;justify-content: space-between;flex-wrap:wrap;}
    .ui-x--center {align-items: center;}
    .ui-x__row {margin-bottom: 15px;}
    .ui-x.ui-x--align-vert-center {align-items: center;}
    .ui-x__1elem{width: 100%;}
    .ui-x__2elem{width: calc(50% - 7.5px);}
    .ui-x__3-4elem{width: calc(67% - 7.5px);  }
    .ui-x__3elem{width: calc(33.333% - 7.5px);}
    .ui-x__4elem{width: calc(25% - 7.5px);  }
    .ui-x__--center{margin:auto;}
    @media(max-width: 600px) {
      .ui-x {flex-direction: column;}
      [class*="ui-x__"] {width: 100%;}
    }
  `
})




/*
-------------------------------
* FORM
-------------------------------
*/

export const FormControlSubmit = (opt={}) => {
  const form = opt.form??null
  const btn = opt.btn??null
  const submitCallBack = opt.submitCallBack??null
  const cancelCallBack = opt.cancelCallBack??null
  const errorClassName = 'form-field-error'
  
  if(form) {
    const btnText = btn?.getAttribute('data-text')??btn?.textContent??''
    form.setAttribute('novalidate', 'novalidate')
    
    InjectStyles({
      name:'formControlSubmit',
      styles: `
        input.form-field-error, select.form-field-error, textarea.form-field-error, button.form-field-error{border-color:#ff0000;}
        .form-alert-box{display:flex;align-items:center;justify-content:center;text-align:center;padding:6px 6px;background-color:#ff0000;font-size:0.8rem;line-height: 1rem;color:#fff;margin:8px 0;}
        .form-success-submit__inner {display:flex;flex-direction:column;}
        .form-success-submit__icon{display:flex;align-items:center;justify-content:center;margin-bottom:8px;}
        .form-success-submit__icon>svg{width:80px;}
        .form-success-submit__message{display:flex;align-items:center;justify-content:center;font-size:1.2rem;color:green;}
        `
    })

    
    let responseValidation = null
    const validation = () => {
      const formData = new FormData(form)
      const fields = {}
      const data = {}
      const emptyKeys = []
      const emptyRequiredKeys = []

      
      //const successClassName = 'form-field-success'

      for(let [key, value] of formData) {
        data[key] = value

        //==> Empty
        if(!value) emptyKeys.push(key)

        

        //==> fields
        const field = form.querySelector(`[name="${key}"]`)
        if(field) {
          //==> Empty Required
          if(!value&&field.required) emptyRequiredKeys.push(key)

          fields[key] = field
          const events = ['input', 'change']
          events.forEach(event => field.addEventListener(event, () => field.classList.remove(errorClassName)))
        }

        //==> Required
        if(field.required) {
          if(!value) {
            field.classList.add(errorClassName)
          } else {
            field.classList.remove(errorClassName)
          }
        }

        //==> Min value length
        //if(value?.length)
      }

      return {data, emptyKeys, emptyRequiredKeys, fields}
    }

    const customValidation = arg => {
      const arr = Object.entries(arg)
      if(!responseValidation) return
      const errors = {}
      let response = true

      if(arr.length>0) {
        const {data, fields} = responseValidation
        arr.forEach(item => {
          const key = item[0]
          const rules = item[1]??null
          const fieldContent = data[key]
          if(rules) {
            const rulesArr = rules.split('|')
            //console.log('rulesArr', rulesArr)
            rulesArr.forEach(rule => {
              const sizeRule = rule.toLowerCase().substring(0, 3)
              const typeRule = rule.toLowerCase().substring(0, 4)

              //==> REQUIRED
              if(rule==='required') {
                if(!fieldContent) {
                  if(!errors[key]) errors[key] = {}
                  errors[key].required = 'Champ obligatoir, veuillez le renseigner'
                  fields[key].classList.add(errorClassName)
                }
              } else

              //==> MIN & MAX
              if(sizeRule&&['min', 'max'].indexOf(sizeRule)>-1) {
                const length = Number(rule.substring(4))
                if(length&&length>0) {
                  //=>min
                  if(sizeRule==='min'&&fieldContent?.length<length) {
                    if(!errors[key]) errors[key] = {}
                    errors[key].min = `Ce champ doit contenir minimum ${length} caractère${(length>1)?'s':''}`
                    fields[key].classList.add(errorClassName)
                  } else 
                  if(sizeRule==='max'&&fieldContent?.length>length) {
                    if(!errors[key]) errors[key] = {}
                    errors[key].max = `Ce champ doit contenir maximum ${length} caractère${(length>1)?'s':''}`
                    fields[key].classList.add(errorClassName)
                  }
                }
              } else

              //==> TYPE: string | number | boolean | email
              if(typeRule&&typeRule==='type') {
                const typeValue = rule.substring(5)
                switch (typeValue) {
                  case 'number':
                    if(isNaN(fieldContent)) {
                      if(!errors[key]) errors[key] = {}
                      errors[key].type = 'Ce champ est de type numeric'
                      fields[key].classList.add(errorClassName)
                    }
                  break

                  case 'string':
                    if(typeof fieldContent!=='string') {
                      if(!errors[key]) errors[key] = {}
                      errors[key].type = 'Ce champ est de type text'
                      fields[key].classList.add(errorClassName)
                    }
                  break

                  case 'boolean':
                    if(typeof fieldContent!=='boolean') {
                      if(!errors[key]) errors[key] = {}
                      errors[key].type = 'Ce champ est de type boolean'
                      fields[key].classList.add(errorClassName)
                    }
                  break

                  case 'email':
                    const emailRegExp = /^[^\s@]+@[^\s@]+\.[^\s@]{2,10}$/im  // eslint-disable-line
                    if(!fieldContent.match(emailRegExp)) {
                      if(!errors[key]) errors[key] = {}
                      errors[key].type = 'Votre email n\'est pas valide'
                      fields[key].classList.add(errorClassName)
                    }
                  break
                  case 'phone':
                    ///^[\+]?[(]?[0-9]{3}?[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/
                    //=>BJ +(229) 97-00-00-00
                    const phoneRegExp = /^[\+]?[(]?[0-9]{3}?[)]?[-\s\.]?[0-9]{2}[-\s\.]?[0-9]{2}[-\s\.]?[0-9]{2}[-\s\.]?[0-9]{2}$/   // eslint-disable-line
                    
                    if(!fieldContent.match(phoneRegExp)) {
                      if(!errors[key]) errors[key] = {}
                      errors[key].type = 'Votre téléphone n\'est pas valide'
                      fields[key].classList.add(errorClassName)
                    }
                  break
  
                }
              }

              //console.log('responseValidation', responseValidation, errors, (Object.keys(errors).length>0)?false:true)
            })
          }
        })
      }
      response = (Object.keys(errors).length>0)?false:true
      return response
    }

    const initSubmit = () => {
      //console.log('submit>>0')
      const errorBlock = form.querySelector('[data-id="form-error-box"]')
      if(errorBlock) errorBlock.remove()
      if(btn) {
        btn.disabled = true
        btn.textContent = 'loading... '
      }
      
    }

    const stopedSubmit = () => {
      if(btn) {
        btn.textContent = btnText
        btn.disabled = false
      }
      
    }

    const showFormError = message => {
      if(message) {
        const errorBlock = form.querySelector('[data-id="form-error-box"]')
        if(errorBlock) errorBlock.remove()
        form.insertAdjacentHTML('beforeend', `<div class="form-alert-box" data-id="form-error-box">${message}</div>`)
        stopedSubmit()
      }
    }

    const successFormSubmit = (successOpt={}) => {
      const message = successOpt.message??'Success'
      const refresh = successOpt.refresh??false
      const afterSuccessCallBack = successOpt.afterSuccessCallBack??null
      const successClassName = 'form-success-submit'
      const successBox = document.createElement('div')
      successBox.classList = successClassName
      successBox.innerHTML = `
        <div class="${successClassName}__inner">
          <div class="${successClassName}__icon">
            <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 117.72 117.72" style="enable-background:new 0 0 117.72 117.72" xml:space="preserve"><style type="text/css"><![CDATA[
            .st0{fill:#01A601;}]]></style><g><path class="st0" d="M58.86,0c9.13,0,17.77,2.08,25.49,5.79c-3.16,2.5-6.09,4.9-8.82,7.21c-5.2-1.89-10.81-2.92-16.66-2.92 c-13.47,0-25.67,5.46-34.49,14.29c-8.83,8.83-14.29,21.02-14.29,34.49c0,13.47,5.46,25.66,14.29,34.49 c8.83,8.83,21.02,14.29,34.49,14.29s25.67-5.46,34.49-14.29c8.83-8.83,14.29-21.02,14.29-34.49c0-3.2-0.31-6.34-0.9-9.37 c2.53-3.3,5.12-6.59,7.77-9.85c2.08,6.02,3.21,12.49,3.21,19.22c0,16.25-6.59,30.97-17.24,41.62 c-10.65,10.65-25.37,17.24-41.62,17.24c-16.25,0-30.97-6.59-41.62-17.24C6.59,89.83,0,75.11,0,58.86 c0-16.25,6.59-30.97,17.24-41.62S42.61,0,58.86,0L58.86,0z M31.44,49.19L45.8,49l1.07,0.28c2.9,1.67,5.63,3.58,8.18,5.74 c1.84,1.56,3.6,3.26,5.27,5.1c5.15-8.29,10.64-15.9,16.44-22.9c6.35-7.67,13.09-14.63,20.17-20.98l1.4-0.54H114l-3.16,3.51 C101.13,30,92.32,41.15,84.36,52.65C76.4,64.16,69.28,76.04,62.95,88.27l-1.97,3.8l-1.81-3.87c-3.34-7.17-7.34-13.75-12.11-19.63 c-4.77-5.88-10.32-11.1-16.79-15.54L31.44,49.19L31.44,49.19z"/></g></svg>
          </div>
          <div class="${successClassName}__message">${message}</div>
        </div>
      `
      form.parentNode.replaceChild(successBox, form)

      //==> Refresh
      if(refresh) {
        setTimeout(() => {
          document.location.reload()
        }, 2000)
      }

      //==> After success
      if(afterSuccessCallBack) {
        setTimeout(() => {
          afterSuccessCallBack()
        }, 2000)
      }
    }

    const sumbitFunction = e => {
      e.preventDefault()
      //console.log('submit>1')
      if (e.submitter.matches('[data-action="cancel"]')) {
        if(cancelCallBack) cancelCallBack()
        return null
      }
      

      initSubmit()
      responseValidation = validation()
      if(submitCallBack) submitCallBack({...responseValidation, stopedSubmit, showFormError, successFormSubmit, customValidation})
    }
    //console.log('submit>0')

    form.addEventListener('submit', sumbitFunction)

    // form.addEventListener('submit', e => {
    //   e.preventDefault()

    //   if (e.submitter.matches('[data-action="cancel"]')) {
    //     if(cancelCallBack) cancelCallBack()
    //     return null
    //   }

    //   initSubmit()
    //   responseValidation = validation()
    //   if(submitCallBack) submitCallBack({...responseValidation, stopedSubmit, showFormError, successFormSubmit, customValidation})
    //   //console.log('submit')
    // })

    return {
      successFormSubmit,
      showFormError,
      stopedSubmit
    }
  }

}

//==> 
export const validateEmail = email => {
  return email.match(/^\w+([-]?\w+)*@\w+([-]?\w+)*(\.\w{2,3})+$/)
}



/*
----------------------------------------------------
* Show & Hide password
----------------------------------------------------
*/
export const ControlPasswords = (opt={}) => {
  const section = opt.section??document
  const generator = opt.generator??false
  const getAllPasswordField = section.querySelectorAll('input[type="password"]')
  if(getAllPasswordField) {
    InjectStyles({
      name:'controlPasswordField',
      styles: `
        .control-stage-password {
          display: flex;
          align-items: center;
          justify-content:center;
          width: 40px;
          height: 36px;
          border-radius: 0 3px 3px 0;
          position: absolute;
          top: 1px;
          right: 1px;
          cursor: pointer;
        }
        .generator-password-btn {
          position: absolute;
          /*right: 38px;
          top: 6px;*/
          left: 5px;
          top: 34px;
          cursor: pointer;
          display: flex;
          align-items: center;
          font-size: 0.7rem;
          color:#b4bfc1;
        }
        .generator-password-btn .text {
          display: inline-block;
          margin-left:4px;
        }
        .key-svg {
          width: 20px;
          height:20px;
          fill:#b4bfc1;
        }
        .generator-password-btn:hover {
          color:#78959b;
        }
        .generator-password-btn:hover .key-svg {
          fill:#78959b;
        }
        `
    })

    const getRandomArbitrary = (min, max) => Math.ceil(Math.random()*(max-min) + min)
    const replaceAt = (str, i, replacement) => {
      const maxI = str.length-1
      const strSize = str.length
      const L1 = i
      const L2 = (i+1>=maxI)? maxI: i+1
      let STR_1 = ''
      let STR_2 = ''
      if(i===0) {
        STR_1 = ''
        STR_2 = str.substring(1)
      } else
      if(i===maxI) {
        STR_1 = str.substring(0, maxI)
        STR_2 = ''
      } else {
        STR_1 = str.substring(0, L1)
        STR_2 = str.substring(L2, strSize)
      }
      return `${STR_1}${replacement}${STR_2}`
    }

    const generatPassword = (size=8) => {
      if(size<8) return
      const upperString = 'abcdefghijklmnopqrstuvwxyz'
      const calmString = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'
      const numeric = '1234567890'
      const punctuation = '!@#$%^&*()_+~`|}{[]\:;?><,./-=' //eslint-disable-line
      const globalString = `${upperString}${punctuation}${numeric}${calmString}`
      let password = ''

      for (let i = 0; i < size; i++) {
        const p = getRandomArbitrary(0, globalString.length-1)
        password += globalString.charAt(p)
      }
      if(!/[A-Z]/.test(password)) {
        const str = calmString.charAt(getRandomArbitrary(0, calmString.length-1))
        const i = getRandomArbitrary(0, size-1)
        password = replaceAt(password, i, str)
      }
      if(!/[0-9]/.test(password)) {
        const str = numeric.charAt(getRandomArbitrary(0, numeric.length-1))
        const i = getRandomArbitrary(0, size-1)
        password = replaceAt(password, i, str)
      }
      if(!/[!@#$%^&*()_+~`|}{[\]\:;?><,.\/-=]/.test(password)) { //eslint-disable-line
        const str = numeric.charAt(getRandomArbitrary(0, numeric.length-1))
        const i = getRandomArbitrary(0, size-1)
        password = replaceAt(password, i, str)
      }
      return password
    }

    getAllPasswordField.forEach(field => {
      if(!field.hasAttribute('password-control')) {
        field.setAttribute('password-control', 'true')

        //=>
        const wrapper = document.createElement('div')
        wrapper.classList = 'password-wrap'
        field.parentNode.insertBefore(wrapper, field)
        wrapper.appendChild(field)
        

        const svgOpenEye = `
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="12" cy="12" r="3.4" stroke="#809198" stroke-width="1.2"/>
          <path d="M12 18.4C7.23822 18.4 3.21836 15.7145 1.64788 12C3.21836 8.28554 7.23822 5.6 12 5.6C16.7618 5.6 20.7816 8.28555 22.3521 12C20.7816 15.7145 16.7618 18.4 12 18.4Z" stroke="#809198" stroke-width="1.2"/>
          </svg>        
        `
        const svgClosedEye = `
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M2.5 3L21 21.5" stroke="#809198" stroke-width="1.5"/>
          <path fill-rule="evenodd" clip-rule="evenodd" d="M19.1352 16.8067C20.8897 15.5836 22.2462 13.9199 23 12C21.3988 7.92183 17.0784 5 12 5C10.5841 5 9.2271 5.22713 7.97154 5.64312L8.9337 6.60528C9.9002 6.34229 10.9291 6.2 12 6.2C16.4402 6.2 20.1594 8.64618 21.6965 12C20.9799 13.5637 19.7889 14.93 18.2716 15.9432L19.1352 16.8067ZM5.14651 8.47493L4.29144 7.61987C2.81445 8.79169 1.66951 10.2948 1 12C2.60118 16.0782 6.92156 19 12 19C13.1304 19 14.2232 18.8552 15.2568 18.5852L14.2554 17.5838C13.5308 17.7252 12.7764 17.8 12 17.8C7.55984 17.8 3.84063 15.3538 2.30346 12C2.9258 10.6422 3.9058 9.43312 5.14651 8.47493ZM12.6233 15.9517C12.4202 15.9835 12.212 16 12 16C9.79086 16 8 14.2091 8 12C8 11.788 8.0165 11.5798 8.04827 11.3767L9.26246 12.5909C9.49278 13.663 10.337 14.5072 11.4091 14.7375L12.6233 15.9517ZM15.7428 13.4143C15.909 12.9746 16 12.4979 16 12C16 9.79086 14.2091 8 12 8C11.5021 8 11.0254 8.09098 10.5857 8.25723L11.5624 9.23399C11.705 9.21162 11.8511 9.2 12 9.2C13.5464 9.2 14.8 10.4536 14.8 12C14.8 12.1489 14.7884 12.295 14.766 12.4376L15.7428 13.4143Z" fill="#809198"/>
          </svg>
        `

        //=>
        const btnToggle = document.createElement('span')
        btnToggle.classList = 'control-stage-password'
        btnToggle.innerHTML = svgClosedEye
        btnToggle.addEventListener('click', e => {
          e.preventDefault()
          
          const fieldType = field.type
          if(fieldType==='password') {
            field.setAttribute('type', 'text')
            btnToggle.innerHTML = svgOpenEye
          } else {
            field.setAttribute('type', 'password')
            btnToggle.innerHTML = svgClosedEye
          }
        })
        wrapper.appendChild(btnToggle)


        //===> Generator
        if(generator) {
          const btnGenerator = document.createElement('span')
          btnGenerator.classList = 'generator-password-btn'
          btnGenerator.innerHTML =`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" style="null"  height="48" width="48" class="key-svg">
              <path d="M14 36q-5 0-8.5-3.5T2 24q0-5 3.5-8.5T14 12q3.9 0 6.575 1.875 2.675 1.875 3.975 4.975H46v10.3h-5.3V36h-9.3v-6.85h-6.85q-1.3 3.1-3.975 4.975Q17.9 36 14 36Zm0-3q3.55 0 5.825-2.35 2.275-2.35 2.675-4.5h12.1V33h3.1v-6.85H43v-4.3H22.5q-.4-2.15-2.675-4.5T14 15q-3.75 0-6.375 2.625T5 24q0 3.75 2.625 6.375T14 33Zm0-5.6q1.45 0 2.425-.975.975-.975.975-2.425 0-1.45-.975-2.425Q15.45 20.6 14 20.6q-1.45 0-2.425.975Q10.6 22.55 10.6 24q0 1.45.975 2.425.975.975 2.425.975Zm0-3.4Z"/>
            </svg> 
            <span class="text">Générer</span>
          `
          field.parentNode.appendChild(btnGenerator)
          btnGenerator.addEventListener('click', e => {
            e.preventDefault()
            field.value = generatPassword()
          })
          // field.addEventListener('focus', e => {
          //   e.preventDefault()
          //   field.parentNode.appendChild(btnGenerator)
          // })

          // field.addEventListener('focusout', e => {
          //   e.preventDefault()
          //   ///btnGenerator.parentNode.removeChild(btnGenerator)
          // })
        }

        
      }
      
    })
  }
}