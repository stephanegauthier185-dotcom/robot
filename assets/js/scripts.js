import Dropdown from './ui/dropdown.js'
import MODAL from './ui/modal.js'

window.MODAL = MODAL; // Make MODAL class globally available

import {baseUrl} from './modules/global_module.js'

/**----------=========== User BTN ===========----------- **/
const userBtn = document.body.querySelector('[data-id="header-user-menu"]')
const userId = userBtn?.getAttribute('user')
if(userBtn) {
  //const baseUrl = ''
  const userMenuContent = `
    <span class="cpn-user-menu">
      <div class="cpn-user-menu__inner">
        <div class="cpn-user-menu__head">
          <span class="user-name"></span>
        </div>
        <div class="cpn-user-menu__body">
          <ul class="ui-dropdown__list">
            <li class="ui-dropdown__list-item">
              <a href="${userId == 'admin' ? baseUrl + 'admins/myaccount' : baseUrl + 'clients/myaccount'}" class="cpn-user-menu__link">
                <span class="cpn-user-menu__logout-text">My Account</span>
              </a>
            </li>
            <li class="ui-dropdown__list-item">
              <a href="${userId == 'admin' ? baseUrl + 'admins/myaccount' : baseUrl + 'clients/myaccount'}" class="cpn-user-menu__link">
                <span class="cpn-user-menu__logout-text">Change password</span>
              </a>
            </li>
          </ul>
        </div>
        <div class="cpn-user-menu__footer">
          <a href="${baseUrl}logout" class="cpn-user-menu__logout">
            <i class="icon-logout"></i>
            <span class="cpn-user-menu__logout-text">Sign out</span>
          </a>
        </div>
      </div>
    </span>
  `
  const dropdown = new Dropdown({
    autoCreate: false,
    content: userMenuContent,
    idName: 'user-menu--click',
    className: 'header-user-menu',
    // callBack: dropdownElem => {
    //   const changePasswordBtn = dropdownElem.querySelector('button[data-action="changePassword"]')
    //   if(changePasswordBtn) {
    //     const modalContent = () => {
    //       const modalContent = document.createDocumentFragment()
    //       const className = 'modal-change-password'
    //       const formId = 'change-password-form'
    //       const modalInner = document.createElement('div')
    //       modalInner.classList = className
    //       modalInner.innerHTML = `
    //         <div class="ui-modal__head">
    //           <h2 class="ui-modal__title">Changer de mot de passe</h2>
    //         </div>
    //         <div class="ui-modal__body">
    //           <form method="post" class="cpn-form" id="${formId}">
    //             <div class="cpn-form__row">
    //               <label for="userPasswordField" class="cpn-form__label">Mot de passe <span class="cpn-form__label-required">*</span></label>
    //               <input type="password" name="password" id="userPasswordField">
    //             </div>
    //               <div class="cpn-form__bottom">
    //                 <button class="cpn-btn cpn-form__btn">Annuler</button>
    //                 <button class="cpn-btn cpn-form__btn" name="submit" data-action="submit">Modifier</button>
    //               </div>
    //           </form>
    //         </div>
    //       `
    //       modalContent.appendChild(modalInner)
      
    //       const form = modalInner.querySelector(`form#${formId}`)
    //       if(form) {
    //         const btn = form.querySelector('button[data-action="submit"]')
    //         if(!btn) return
    //         ControlPasswords({section:form})
    //         //=> SEND FORM
    //         const submitCallBack = arg => {
    //           const {data, showFormError, emptyKeys, successFormSubmit} = arg
    //           //console.log('data', data, userId)
    //           if(emptyKeys?.length>0) {
    //             showFormError('Désolé, veuillez renseigner les champs obligatoires.')
    //           } else {
                
    //             const password = data.password
    //             if(password.length>=8){
    //               const formData = new FormData()
    //               formData.append('userId', userId)
    //               formData.append('dataItem', JSON.stringify({
    //                 password
    //               }))
    //               AppFetch(`${baseUrl}_api/users/update/${userId}`, {
    //                 method: 'post',
    //                 body: formData
    //               }).then(responseAddUnit => {
    //                 if(responseAddUnit?.status==='success') {
    //                   console.log('responseAddUnit', responseAddUnit)
    //                   successFormSubmit({refresh:true})
    //                 } else {
    //                   showFormError(responseAddUnit?.message??'Désolé, une erreur est survenue lors de la connexion.')
    //                 }
                    
    //               })
    //             } else {
    //               showFormError('Désolé, mot de passe trop court. Min 8 caractères')
    //             }
    //           }
    //         }
    //         FormControlSubmit({form, btn, submitCallBack})
    //       }
    //       return modalContent
    //     }
    //     changePasswordBtn.addEventListener('click', e => {
    //       e.preventDefault()
    //       const modal = new MODAL({
    //         id:'modalChangePassWord',
    //         className: 'wdg-modal--default',
    //         modalContent: modalContent(),
    //         width: '450px',
    //       })
    //     })
    //   }
    // }
  })

  userBtn.addEventListener('click', e => {
    e.preventDefault()
    console.log('dropdown', dropdown)
    dropdown.create(e)
  })
  
}


/**----------=========== Withdrawell BTN ===========----------- **/
const withdrawellBtn = document.body.querySelector('[data-id="user-withdrawell"]')
if(withdrawellBtn) {
  let modal

  const modalContent = () => {
    const modalContent = document.createDocumentFragment()
    const className = "modalUserWithdrawell";
    const formId = "modalUserWithdrawellForm";
    const modalInner = document.createElement("div")
    modalInner.classList = className;
    modalInner.innerHTML = `
      <div class="ui-modal__head">
        <h2 class="ui-modal__title">Withdrawal</h2>
      </div>
      <div class="ui-modal__body">
        <form method="post" action="/clients/withdrawal" class="cpn-form" id="${formId}">
          <div class="cpm-form__row">
            <label for="userWithdrawellAmount" class="cpm-form__label">Amount <span class="cpn-form__label-required">*</span></label>
            <input type="number" name="amount" id="userWithdrawellAmount" required>
          </div>
          <div class="cpm-form__row">
            <label for="userWithdrawellAddress" class="cpm-form__label">Withdrawal Address (ETH) <span class="cpn-form__label-required">*</span></label>
            <input type="text" name="address" id="userWithdrawellAddress" required>
          </div>
          <div class="cpn-form__bottom">
            <button type="button" class="cpn-btn cpn-form__btn" data-close-modal>Cancel</button>
            <button type="submit" class="cpm-form__submit-btn" name="submit">Withdraw</button>
          </div>
        </form>
      </div>
    `

    modalContent.appendChild(modalInner);

    // Add event listener to the close button inside the modal
    const closeModalBtn = modalInner.querySelector('[data-close-modal]');
    closeModalBtn.addEventListener('click', () => {
      modal.close();
    });

    return modalContent;
  }

  withdrawellBtn.addEventListener('click', e => {
    e.preventDefault()
    modal = new  MODAL({
      id: "modalUserWithdrawell",
      className: "modalUser--default",
      modalContent: modalContent(),
      width: "500px",
    })
  })
  
}


/**----------=========== Ask Credit BTN ===========----------- **/
const askCreditBtn = document.body.querySelector('[data-id="user-askCredit"]')
if(askCreditBtn) {
  let modal

  const modalContent = () => {
    //const currentDate = GlabalsModules.getDATE()
    //console.log('date>>', currentDate.lastDayOfMonth)
    const modalContent = document.createDocumentFragment()
    const className = "modalUseraskCredit";
    const formId = "modalUseraskCreditForm";
    const modalInner = document.createElement("div")
    modalInner.classList = className;
    modalInner.innerHTML = `
      <div class="ui-modal__head">
        <h2 class="ui-modal__title">Ask Credit</h2>
      </div>
      <div class="ui-modal__body">
        <form method="post" class="cpn-form" id="${formId}">
          <div class="cpm-form__row">
            <label for="useraskCreditField" class="cpm-form__label">Amount <span class="cpn-form__label-required">*</span></label>
            <input type="number" name="amount" id="useraskCreditField">
          </div>
          <div class="cpm-form__row">
            <label for="useraskCreditField" class="cpm-form__label">Description</label>
            <input type="text" name="amount" id="useraskCreditField">
          </div>
          <div class="cpn-form__bottom">
            <button class="cpn-btn cpn-form__btn">Annuler</button>
            <button class="cpm-form__submit-btn" name="submit" data-action="submit">Send</button>
          </div>
        </form>
      </div>
    `

    modalContent.appendChild(modalInner);
    return modalContent;
  }

  askCreditBtn.addEventListener('click', e => {
    e.preventDefault()
    modal = new  MODAL({
      id: "modalUseraskCredit",
      className: "modalUser--default",
      modalContent: modalContent(),
      width: "500px",
    })
    console.log('askCreditBtn')
  })
  
}


/**----------=========== PENDING ADMINS ===========----------- **/
// Sélection des boutons d'action
const actionButtons = document.querySelectorAll('[data-action="validate"], [data-action="reject"]');

// Vérifie que la classe MODAL existe avant de continuer
if (typeof MODAL !== "undefined" && actionButtons.length > 0) {
  actionButtons.forEach(button => {
    button.addEventListener("click", e => {
      e.preventDefault();

      const action = button.dataset.action; // "validate" ou "reject"
      const modalTitle = action === "validate" ? "Validation de la demande" : "Rejet de la demande";
      const modalText = action === "validate"
        ? "Êtes-vous sûr de vouloir valider cette demande ?"
        : "Êtes-vous sûr de vouloir rejeter cette demande ?";

      // Création du contenu du modal
      const modalContent = document.createDocumentFragment();
      const modalInner = document.createElement("div");
      modalInner.classList = "modalUserAction";
      modalInner.innerHTML = `
        <div class="ui-modal__head">
          <h2 class="ui-modal__title">${modalTitle}</h2>
        </div>
        <div class="ui-modal__body">
          <p>${modalText}</p>
          <div class="cpn-form__bottom" style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 1.5rem;">
            <button class="cpn-btn cpn-form__btn" data-close>Non</button>
            <button class="cpm-form__submit-btn" data-confirm>Oui</button>
          </div>
        </div>
      `;

      modalContent.appendChild(modalInner);

      // Création du modal via ta classe MODAL
      const modal = new MODAL({
        id: `modalUserAction_${action}`,
        className: "modalUser--default",
        modalContent: modalContent,
        width: "400px",
      });

      // Gestion des boutons Oui / Non
      modalInner.querySelector("[data-close]").addEventListener("click", e => {
        e.preventDefault();
        modal.close();
      });

      modalInner.querySelector("[data-confirm]").addEventListener("click", e => {
        e.preventDefault();
        modal.close();

        // Exécution de l'opération correspondante
        if (action === "validate") {
          console.log("Demande validée ✅");
          // ici tu pourras faire un fetch POST ou autre traitement
        } else {
          console.log("Demande rejetée ❌");
          // idem pour le rejet
        }
      });
    });
  });
}





