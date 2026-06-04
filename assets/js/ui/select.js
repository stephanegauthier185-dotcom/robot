export default class C_SELECT {
  /*
  * 1==>(class) ui-select-parent: When you have a problem with z-index, add the class 'ui-select-parent' to maximun parent (this witch content ui-select) of this ui-select
  * 2==>(attr) maxHeight: When is added, he controled the maxHeight of this select
  */
  constructor (opt={}) {
    this.section = opt.section??document
    this.parentSelctor = opt.parentSelctor??null
    this.selectClassName = 'ui-select'
    this.className = opt.className??''

    this.originalSelect = opt.originalSelect??null
    this.authorizationSearchField = opt.authorizationSearchField??true

    this.autoCreate = opt.autoCreate??true
    this.defaultMaxHeight = 300

    this.currentValue = null

    
    if(this.autoCreate) {
      this.make()
    }


    //===>Default css
    const fieldBorderColor = '#90adcf'
    const STYLE = `
      .ui-hide-elem{display:none!important;}
      .ui-disabled{pointer-events:none!important;background-color:#74727229!important;color: #d8d8d8!important;}
      .ui-disabled .ui-select__label-btn-text{color: #d8d8d8!important;}
      .ui-select__parent,.ui-select-parent{z-index:10;}
      .ui-select__parent--active,.ui-select-parent--active{z-index:100;}
      .ui-select__origin{position:absolute;visibility:hidden;width:0;height:0;left:-2000px;}
      .ui-select__label-btn{position:relative;display:flex;align-items:center;width:100%;height:40px;border:solid 1px ${fieldBorderColor};padding: 5px 20px 5px 5px;border-radius:6px;}
      .ui-select__label-btn::after{content:"";position:absolute;width:16px;height:16px;background-color:${fieldBorderColor};-webkit-mask-image: url('/assets/js/ui/img/icon-arrow-bottom.svg');-webkit-mask-size: 16px 16px;-webkit-mask-repeat: no-repeat;-webkit-mask-position:center;right:4px;top:calc(50% - 8px);transition: transform .3s linear;}
      .ui-select__main{position:absolute;width:100%;max-height:0;overflow:hidden;transition:max-height .3s linear;top:auto;left:0;background-color:#fff;}
      .ui-select__main.ui-select__main--open{max-height:${this.defaultMaxHeight}px;box-shadow:0 0 3px #0000005c;border-left:solid 1px #f0f0f0;border-right:solid 1px #f0f0f0;background-color:#fff;}
      .ui-select__filter-wrap{padding:5px 10px}
      .ui-select__empty-resultat{text-align: center;display: block;color: red;padding:10px;}
      ui-select__empty-resultat.ui-hide-elem{padding:0;}
      .ui-select__options-list{max-height:${this.defaultMaxHeight-50}px;overflow-y:auto;}
      .ui-select__options-list::-webkit-scrollbar {width:4px;height:4px;}
      .ui-select__options-list::-webkit-scrollbar-thumb {width: 30%;height:4px;background-color: #A8AAB1 !important;outline: none;border-radius: 4px;}
      .ui-select__options-list::-webkit-scrollbar-track-piece {width: 6px;background-color: #c6cada !important;border-radius: 5px;box-shadow: none;border: none;}
      .ui-select__option{display:flex;align-items:center;cursor:pointer;font-size:0.8rem;height: 30px;padding:5px 5px;}
      .ui-select__option:hover{background-color:#cecece;}
      `.replace(/\n/g, '').replace(/\s{2,10}\./g, '.').replace(/:\s{1,10}/g, ':')

    const existStyleBlock = document.querySelector('style[data-ui]')
    const widgetName = 'c_select'
    if(existStyleBlock) {
      const listWidgets = existStyleBlock.getAttribute('data-ui').split(' ')
      if(listWidgets.indexOf(widgetName)===-1) {
        existStyleBlock.insertAdjacentText('beforeend', STYLE)
        listWidgets.push(widgetName)
        existStyleBlock.setAttribute('data-ui', listWidgets.join(' '))
      }
      
    } else {
      const style = document.createElement('style')
      style.setAttribute('data-ui', widgetName)
      style.innerHTML = STYLE
      document.head.appendChild(style)
    }


    document.addEventListener('click', e => {
      const openedSelectedUi = document.querySelector('[data-ui="select-ui"][data-state="open"]')
      if(openedSelectedUi&&!e.target.closest('[data-ui="select-ui"][data-state="open"]')) {
        const selectWrapper = openedSelectedUi
        this.actions().OpenCloseOptions(selectWrapper, 'close')
      }
    })
  }


  create(opt={}) {
    const originalSelect = opt?.originalSelect??null
    const optionsData = opt?.optionsData??[]
    const showSearchField = this.authorizationSearchField&&(optionsData.length>10)
    const selectClassName = this.selectClassName
    let oldSelectValue = null
    let selectValue = null
    

    const initOriginalSelectClassList = Object.values(JSON.parse(JSON.stringify(originalSelect.classList)))

    if(this.parentSelctor) {
      originalSelect.closest(this.parentSelctor)?.classList.add(`${selectClassName}__parent`)
    }


    //===>
    const makeLabelContent = (label, schemaCallback=null) => {
      if(!label) return null
      console.log('labelContent', label)
      let labelContent = `
        <span class="${selectClassName}__label-btn-text" data-id="label-text">${label}</span>
      `
      if(schemaCallback) labelContent = schemaCallback(label)
      return labelContent
    }

    //===>
    const makeOptionContent = (text, schemaCallback=null) => {
      if(!text) return null
      let optionContent = `
        <span class="${selectClassName}__label-btn-text" data-id="option-text">${text}</span>
      `
      if(schemaCallback) optionContent = schemaCallback(text)
      return optionContent
    }

    //===>
    const triggerChange = element => {
      let changeEvent = new Event('change')
      element.dispatchEvent(changeEvent)
    }

    

    

    //==>>> Default Selected
    const defaultSelected = optionsData?.find(f => f.selected===true)??optionsData[0]

    const constructor = async () => {
      const newSelect =  await new Promise((resolve, reject) => {
        if(originalSelect) {
          const selectId = this.actions().GenerateRandomCode(8)
          const mainOpenClassName = `${selectClassName}__main--open`
          const OpenCloseOptions = this.actions().OpenCloseOptions
          const originalSelectNameAttr = originalSelect.name??null
          

          //==>>
          const selectWrapper = document.createElement('div')
          selectWrapper.setAttribute('data-ui-id', 'select')
          selectWrapper.id = selectId
          selectWrapper.className = `${selectClassName} ${this.className}`
          selectWrapper.dataset.ui = 'select-ui'
          selectWrapper.dataset.state = 'close'
          const originalAttrs = originalSelect.attributes
          if(originalAttrs.getNamedItem('maxheight')) {
            selectWrapper.setAttribute('maxHeight', originalAttrs.getNamedItem('maxheight').value)
            //console.log('attr', originalAttrs.getNamedItem('maxheight'))
          }
          originalSelect.dataset.id = selectId
          if(originalSelectNameAttr) selectWrapper.dataset.name = originalSelectNameAttr
          

          //==>> LABEL
          const selectLabel = document.createElement('div')
          selectLabel.classList = `${selectClassName}__label`
          

          const selectLabelBtn = document.createElement('button')
          selectLabelBtn.classList = `${selectClassName}__label-btn`
          selectLabelBtn.innerHTML = makeLabelContent(defaultSelected?.label??'')
          selectLabelBtn.dataset.id = 'label'

          //===>
          const mutationCallback = (mutationList, observer) => {
            mutationList.forEach(mutation => {
              if(mutation.type === 'attributes' && mutation.attributeName === 'class') {
                // ----- handle class change ------ //
                const originalSelectClassList = Array.from(mutation.target.classList)
                const selectLabelBtnClassList = selectLabelBtn.classList
                const diffClassList = originalSelectClassList.filter(item => !initOriginalSelectClassList.includes(item))
                let newLiveClassList = `${selectClassName}__label-btn`
                if(diffClassList?.length>0) {
                  newLiveClassList = [`${selectClassName}__label-btn`, ...diffClassList].join(' ')
                }
                selectLabelBtn.classList = newLiveClassList
              }
            })  
          }
          const observer = new MutationObserver(mutationCallback)
          observer.observe(originalSelect, {attributes: true})


          //=> CLICK
          selectLabelBtn.addEventListener('click', e => {
            e.preventDefault()
            const existOtherOpenned = document.querySelector('.ui-select__main.ui-select__main--open')
            if(existOtherOpenned) {
              const selctWrap = existOtherOpenned.closest('[data-ui="select-ui"]')
              if(selctWrap!==selectWrapper) OpenCloseOptions(selctWrap, 'close')
            }

            if(selectWrapper.dataset.state==='open') {
              OpenCloseOptions(selectWrapper, 'close')
            } else {
              OpenCloseOptions(selectWrapper, 'open')
            }
          })
          selectLabel.appendChild(selectLabelBtn)
          selectWrapper.appendChild(selectLabel)

          //==>> MAIN
          const selectMain = document.createElement('div')
          selectMain.classList = `${selectClassName}__main`
          selectMain.dataset.id = 'main'

          //=> SEARCH FIELD
          let searchField
          if(showSearchField) {
            const searchFieldWrapper = document.createElement('div')
            searchFieldWrapper.classList = `${selectClassName}__filter-wrap`
            searchField = document.createElement('input')
            searchField.type = 'search'
            searchField.classList = `${selectClassName}__filter-search-field`
            searchField.id = `${selectId}-filter-search-field`
            searchField.dataset.id = 'search'
            searchField.addEventListener('input', e => {
              e.preventDefault()
              const currentValue = searchField.value.toLowerCase()
              const allLI = optionsList.childNodes
              if(allLI) {
                allLI.forEach(li => {
                  const optTextElem = li.querySelector('[data-id="option-text"]')
                  if(optTextElem) {
                    const itText = optTextElem.textContent.toLowerCase()
                    if(itText?.length>0&&itText.indexOf(currentValue)>-1) {
                      li.classList.remove('ui-hide-elem')
                    } else {
                      li.classList.add('ui-hide-elem')
                    }
                  } else {
                    li.classList.add('ui-hide-elem')
                  }
                })
                const totalResult = optionsList.querySelectorAll('li:not(.ui-hide-elem)')?.length??0
                const emptyBox = optionListWrap.querySelector('[data-id="empty-box"]')
                if(totalResult>0) {
                  emptyBox?.classList.add('ui-hide-elem')
                } else {
                  emptyBox?.classList.remove('ui-hide-elem')
                }
              }
            })
            searchFieldWrapper.appendChild(searchField)
            selectMain.appendChild(searchFieldWrapper)
          }
          
          //=> OPTIONS LIST WRAP
          const optionListWrap = document.createElement('div')
          optionListWrap.classList = `${selectClassName}__options-list-wrap`

          //=> OPTIONS LIST
          const optionsList = document.createElement('ul')
          optionsList.classList = `${selectClassName}__options-list`
          if(optionsData?.length>0) {
            optionsData.forEach(item => {
              //==> OPTION
              const selectOpt = document.createElement('li')
              selectOpt.classList = `${selectClassName}__option`
              selectOpt.innerHTML = makeOptionContent(item.label)
              selectOpt.dataset.id = 'option'
              selectOpt.dataset.value = item.value
              optionsList.appendChild(selectOpt)
      
              //==>
              selectOpt.addEventListener('click', e => {
                e.preventDefault()
                console.log('li-click-->01')
                const prevSelected = optionsData.find(f => f.selected===true)
                if(prevSelected) {
                  prevSelected.selected = false
                  oldSelectValue = prevSelected.value
                }
                item.selected = true
                const selectedValue = item.value
                originalSelect.value = selectedValue
               
                if(prevSelected!==item) {
                  triggerChange(originalSelect)
                  selectLabelBtn.innerHTML = makeLabelContent(item?.label??'')
                  console.log('li-click-->02', item?.label)
                }
                selectValue = selectedValue
                oldSelectValue = selectedValue
                OpenCloseOptions(selectWrapper, 'close')
              })

            })
          }
          optionListWrap.insertAdjacentHTML('beforeend', `
            <div class="${selectClassName}__empty-resultat ui-hide-elem" data-id="empty-box">Aucun resultat!</div>
          `)

          //==>
          originalSelect.addEventListener('change', e => {
            if(oldSelectValue) {
              const newValue = originalSelect.value
              selectValue = newValue

              if(oldSelectValue!=newValue) {
                const oldSelectedItem = optionsData.find(f => f.selected===true)
                if(oldSelectedItem) oldSelectedItem.selected = false
                const newSelectedItem = optionsData.find(f => f.value===newValue)
                if(newSelectedItem) {
                  newSelectedItem.selected = true
                  selectLabelBtn.innerHTML = makeLabelContent(newSelectedItem?.label??'')
                }
              }
            }

            //const prevSelected = optionsData.find(f => f.selected===true)
           
            // const currentValue = this.currentValue
            // selectValue = originalSelect.value
            // console.log('Original Change', currentValue, selectValue)
            // if(currentValue!==selectValue) {
            //   console.log('Original != Change')
            //   const selectedOption = optionsList.querySelector(`li[data-value="${selectValue}"]`)
            //   console.log('selectedOption', selectedOption)
            //   if(selectedOption) {
            //     selectedOption.click()
            //     this.currentValue = selectValue
            //   }
              
            // }
          })

          
          optionListWrap.appendChild(optionsList)
          selectMain.appendChild(optionListWrap)
          selectWrapper.appendChild(selectMain)

          //==> .ui-select-parent
          setTimeout(() => {
            let stopper = true
            let prevParent = null
            const selectParentClassName = 'ui-select-parent'
            while (stopper) {
              const currentParent = (!prevParent)?originalSelect.parentNode:prevParent.parentNode
              const countInnerUiSelect = currentParent?.querySelectorAll('[data-ui="select-ui"]')?.length
              if(countInnerUiSelect===1) {
                if(currentParent===this.section) {
                  if(prevParent) {
                    if(!prevParent.classList.contains(selectParentClassName)) prevParent.classList.add(selectParentClassName)
                  } else {
                    if(!currentParent.classList.contains(selectParentClassName)) currentParent.classList.add(selectParentClassName)
                  }
                  stopper = false
                }
                prevParent = currentParent
              } else if(countInnerUiSelect>1) {
                stopper = false
                if(!prevParent.classList.contains(selectParentClassName)) prevParent.classList.add(selectParentClassName)
              } else {
                stopper = false
                prevParent = null
              }
            }
          }, 500)


          resolve(selectWrapper)
        } else {
          reject('Undefined Original Select')
        }
      })
      return newSelect
    }
    return constructor()
  }


  make(SELECT=this.select) {
    const allSELECT = this.section.querySelectorAll('select')
    if(allSELECT?.length>0) {

      const formatOptions = options => {
        const data = []
        if(options?.length>0) {
          for (const option of options) {
            data.push({
              label: option?.text??null,
              value: option?.value??null,
              selected: option?.selected??false,
              originalIndex: option?.index??null,
              attributes: option?.attributes??null
            })
          }
        }
        return data
      }
      
      for (const originalSelect of allSELECT) {
        if(!originalSelect?.dataset?.ui) {
          originalSelect.dataset.ui = 'select'
          originalSelect.classList.add(`${this.selectClassName}__origin`)
          const optionsData = formatOptions(originalSelect.options)
          this.create({originalSelect, optionsData}).then(selectBox => {
            originalSelect.insertAdjacentElement('afterend', selectBox)
          })
        }
      }
    }
    
    // if(SELECT) {
    //   if(this.originalSelect) {
    //     SELECT.then(select => {
    //       const existModalBackdrop = document.getElementById(this.modalBackdropId)
    //     })
    //   } else {
    //     console.error('UI-Error: No found ORIGINAL SELECT')
    //   }
    // } else {
    //   console.error('UI-Error: No found GENERATED SELECT')
    // }
  }

  actions() {
    return {
      OpenCloseOptions: (selectWrapper=null, action='close') => {
        const selectClassName = this.selectClassName
        const mainOpenClassName = `${selectClassName}__main--open`
        const selectMain = selectWrapper?.querySelector('[data-id="main"]')??null
        const searchField = selectWrapper.querySelector('input[type="search"]')
        const parentOpenClassName = `${selectClassName}-parent--active`
        const optionsListBox = selectMain.querySelector('.ui-select__options-list')
        if(!selectMain||!selectWrapper) return
        const maxHeight = selectWrapper.getAttribute('maxheight')??null
        // const maxHeigth = Number(originalSelect.getAttribute('maxHeight'))??null
        // console.log('maxHeigth', maxHeigth)

        switch (action) {
          case 'open':
            selectMain.classList.add(mainOpenClassName)
            selectWrapper.dataset.state = 'open'
            selectWrapper.closest(`.${selectClassName}-parent`)?.classList?.add(parentOpenClassName)
            if(maxHeight) {
              selectMain.style.cssText = `max-height:${maxHeight}px;`
              optionsListBox.style.cssText = `max-height:${maxHeight-50}px;`
            }
            if(searchField) searchField.focus()
            break
          default:
            selectMain.classList.remove(mainOpenClassName)
            selectWrapper.dataset.state = 'close'
            selectWrapper.closest(`.${selectClassName}-parent`)?.classList?.remove(parentOpenClassName)
            if(maxHeight) {
              selectMain.style.cssText = `max-height:0;`
              optionsListBox.style.cssText = `max-height:${this.defaultMaxHeight-50}px;`
            }
            if(searchField) {
              if(searchField.value?.length>0)  searchField.value = ''
              const inputEvent = new Event('input')
              searchField.dispatchEvent(inputEvent)
            }
            
            break
        }
      },

      GenerateRandomCode: (length, opt={}) => {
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
    }
  }
}