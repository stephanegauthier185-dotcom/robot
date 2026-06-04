import { loadingProcess } from "./global_module.js"
import {  selector } from "./helper_module.js"
export const getAppData = async () => {
  const appSettings = await selector({table:'app_settings', where:{
    'status': 2,
  }})
  //console.log('appSettings', appSettings)
  const appSettingsData = {}
  appSettings.forEach(item => {
    appSettingsData[item.key] = {
      id: item.id,
      name: item.name,
      value: item.value,
      type: item.type,
    }
  })
  return appSettingsData
}


export const adminDefautPage = async (opt={}) => {
  const pageBoxId = opt?.pageBoxId??null
  const pageName = opt?.pageName??null
  const showPageContent = opt?.showPageContent??null

  if(pageBoxId&&showPageContent) {
    //===> LOADING: PROCESS
    loadingProcess({
      id: pageBoxId,
      imgSize: '50px'
    })

    //===> all subsidiaries
    const allSubsidiaries = await selector({
      table: 'subsidiaries',
      where: {},
      onlyOne: false
    })
    console.log(allSubsidiaries)
    let selectedSubsidiary = null

    if(allSubsidiaries) {
      const storageName = 'cmbox'
      const storage = JSON.parse(localStorage.getItem(storageName))??{}
      console.log('storage>>',storage)
      if(storage) {
        let adminStorage = storage?.admin??null
        if(!adminStorage) {
          adminStorage = {}
          storage.admin = adminStorage
        }
        let subsidiaries = adminStorage?.subsidiaries??null
        if(!subsidiaries) {
          subsidiaries = {}
          adminStorage.subsidiaries =  subsidiaries
        }
        let selected = subsidiaries?.selected??null
        if(selected) {
          selectedSubsidiary = selected
        } else {
          selected = selectedSubsidiary 
          subsidiaries.selected = selectedSubsidiary 
        }
      }

      const sidebarMenu = document.querySelector('[data-id="sidebar-subsidisries-list"]')
      if(sidebarMenu) {
        sidebarMenu.innerHTML = ''
        allSubsidiaries.forEach((item, index)=> { 
          const li = document.createElement('li')
          li.classList = 'app-main-template__menu-item subsidiary'
          li.innerHTML = `
            <a href="" class="app-main-template__menu-item-link" data-subsidiary-id="${item.id}">${item.name}</a>
          `
          if(!selectedSubsidiary&&index===0) {
            li.querySelector('a').classList.add('active')
            selectedSubsidiary = item
          } else if(selectedSubsidiary?.id===item.id) {
            li.querySelector('a').classList.add('active')
          } 
          li.addEventListener('click', e => {
            e.preventDefault()
            if(selectedSubsidiary.id!==item.id) {
              const currentActiveLink = li.closest('ul').querySelector('a.active')
              if(currentActiveLink) currentActiveLink.classList.remove('active')
              li.querySelector('a').classList.add('active')
              selectedSubsidiary = item
              storage.admin.subsidiaries.selected = item
              localStorage.setItem(storageName, JSON.stringify(storage))
              showPageContent(selectedSubsidiary)
            }
            
          })
          sidebarMenu.appendChild(li)
        })
      }
      showPageContent(selectedSubsidiary)
    }
  } else {

  }
  
}