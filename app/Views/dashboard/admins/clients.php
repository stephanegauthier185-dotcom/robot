<main class="admins-dashboard">
  <div class="container__">
    <div class="admins-dashboard__inner">
      <?php require_once('app/Views/dashboard/admins/sidebar.php'); ?>

      <section class="admins-dashboard__content">
        <h1 class="h1">List of clients</h1>

        <table id="clientsTable" class="table" style="min-width: 800px;">
          <thead class="table-header">
            <tr class="table-row">
              <th class="table-th">ID</th>
              <th class="table-th">Full Name</th>
              <th class="table-th">Contacts</th>
              <th class="table-th">Address</th>
              <th class="table-th">Status</th>
              <th class="table-th">Actions</th>
            </tr>
          </thead>
          <tbody class="table-body">
            <!-- Data will be inserted by JavaScript -->
          </tbody>
        </table>

        <div class="pagination">
          <button id="prevPage" class="pagination-btn">Previous</button>
          <span id="pageInfo" class="pagination-info"></span>
          <button id="nextPage" class="pagination-btn">Next</button>
        </div>
      </section>
    </div>
  </div>
</main>

<style>
  .admins-dashboard__content {
    flex: 1;
    padding: 20px;
    /* overflow-x: auto; */ /* Removed */
    color: #cbd5e1;
  }
  /* .table {
    width: 100%;
    table-layout: fixed;
  }
  .table-td {
    word-wrap: break-word;
  } */
  .status-active {
    color: #16a34a;
    font-weight: bold;
  }
  .status-inactive {
    color: #ef4444;
  }
  .action-btn.active {
    z-index: 99;
  }
</style>

<script>
  document.addEventListener('DOMContentLoaded', function() {
  // --- Inject PHP data into JavaScript ---
  const clients = <?= json_encode($clients ?? []) ?>;

  // --- Pagination ---
  const rowsPerPage = 10;
  let currentPage = 1;

  const tbody = document.querySelector("#clientsTable tbody");
  const pageInfo = document.querySelector("#pageInfo");
  const prevBtn = document.querySelector("#prevPage");
  const nextBtn = document.querySelector("#nextPage");

  function renderTable() {
    if (!tbody) return;
    tbody.innerHTML = "";
    const start = (currentPage - 1) * rowsPerPage;
    const end = start + rowsPerPage;
    const pageData = clients.slice(start, end);

    if (pageData.length === 0) {
        const tr = document.createElement("tr");
        tr.innerHTML = `<td colspan="6" class="table-td" style="text-align: center;">No clients found.</td>`;
        tbody.appendChild(tr);
        // Hide pagination if no data
        document.querySelector('.pagination').style.display = 'none';
        return;
    }

    document.querySelector('.pagination').style.display = 'flex';

    pageData.forEach(client => {
      const tr = document.createElement("tr");
      const totalRows = Math.min(rowsPerPage, clients.length - start);
      const zIndex = Math.max(9, 9 + totalRows - (client.id - start));
      tr.style.zIndex = zIndex;
      tr.className = 'table-row';

      const statusText = client.status == 1 ? 'Active' : 'Inactive';
      const statusClass = client.status == 1 ? 'status-active' : 'status-inactive';

      tr.innerHTML = `
        <td class="table-td">
          <p class="table-td__text">#${client.id}</p>
        </td>
        <td class="table-td">
          <p class="table-td__text">${client.first_name} ${client.last_name}</p>
        </td>
        <td class="table-td">
          <div class="table-td__contacts">
            <p class="table-td__text">${client.email}</p>
            <p class="table-td__text">${client.phone}</p>
          </div>
        </td>
        <td class="table-td">
          <div class="table-td__address">
            <p class="table-td__text">${client.city || 'N/A'}, ${client.country || 'N/A'}</p>
          </div>
        </td>
        <td class="table-td">
          <p class="table-td__text ${statusClass}">${statusText}</p>
        </td>
        <td class="table-td">
          <div class="action-btn">⋮
            <div class="dropdown">
              <button onclick="location.href='/admins/clients/details?id=${client.id}'" class="dropdown-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
                Details
              </button>
              <button onclick="location.href='/admins/impersonate?id=${client.id}'" class="dropdown-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 15l3-3m0 0l-3-3m3 3H3"/></svg>
                Login As
              </button>
              <button onclick="location.href='/admins/clients/edit-wallet?id=${client.id}'" class="dropdown-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 12V8a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8"/><path d="M18 14v6m-3-3h6"/></svg>
                Changer le solde
              </button>
              <button onclick="editClient(${client.id})" class="dropdown-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 20h9" /><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z" /></svg>
                Edit
              </button>
              <button onclick="openChangePasswordModal(${client.id})" class="dropdown-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 15v-3m0 0v-3m0 3h3m-3 0H9"/><path d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>
                Change Password
              </button>
              <button onclick="deleteClient(${client.id})" class="dropdown-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6" /><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" /><path d="M10 11v6" /><path d="M14 11v6" /><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2" /></svg>
                Delete
              </button>
            </div>
          </div>
        </td>
      `;

      tbody.appendChild(tr);
    });

    if (pageInfo) {
        pageInfo.textContent = `Page ${currentPage} / ${Math.ceil(clients.length / rowsPerPage)}`;
    }
    if (prevBtn) {
        prevBtn.disabled = currentPage === 1;
    }
    if (nextBtn) {
        nextBtn.disabled = end >= clients.length;
    }

    attachDropdownEvents();
  }

  // --- Dropdown ---
  function attachDropdownEvents() {
    document.querySelectorAll(".action-btn").forEach(btn => {
      btn.addEventListener("click", e => {
        e.stopPropagation();
        const wasActive = btn.classList.contains('active');

        // Close all dropdowns
        document.querySelectorAll(".action-btn.active").forEach(activeBtn => {
            activeBtn.classList.remove("active");
            activeBtn.querySelector(".dropdown").classList.remove("show");
        });

        // If the clicked button was not the one that was active, open its dropdown
        if (!wasActive) {
            btn.classList.add("active");
            btn.querySelector(".dropdown").classList.add("show");
        }
      });
    });
  }

  document.addEventListener("click", () => {
    document.querySelectorAll(".action-btn.active").forEach(activeBtn => {
        activeBtn.classList.remove("active");
        activeBtn.querySelector(".dropdown").classList.remove("show");
    });
  });

  // --- Pagination events ---
  if (prevBtn) {
    prevBtn.addEventListener("click", () => {
        if (currentPage > 1) {
        currentPage--;
        renderTable();
        }
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener("click", () => {
        if (currentPage * rowsPerPage < clients.length) {
        currentPage++;
        renderTable();
        }
    });
  }

  // --- Example Functions ---
  window.editClient = function(id) {
    location.href = `/admins/clients/details?id=${id}`;
  }

  window.deleteClient = function(id) {
    alert(`Delete client ${id}`);
  }

  window.openChangePasswordModal = function(clientId) {
    const modalId = `modalChangePass-${clientId}`;
    
    const modalContent = document.createDocumentFragment();
    const modalInner = document.createElement("div");
    modalInner.innerHTML = `
      <div class="ui-modal__head">
        <h2 class="ui-modal__title">Change Password for Client #${clientId}</h2>
      </div>
      <div class="ui-modal__body">
        <form method="post" action="/admins/clients/change-password" class="cpn-form">
          <input type="hidden" name="client_id" value="${clientId}">
          <div class="cpm-form__row">
            <label class="cpm-form__label">New Password <span class="cpn-form__label-required">*</span></label>
            <input type="password" name="new_password" required minlength="8" class="cpn-form__input">
          </div>
          <div class="cpn-form__bottom">
            <button type="button" class="cpn-btn cpn-form__btn" data-close-modal>Cancel</button>
            <button type="submit" class="cpm-form__submit-btn">Update Password</button>
          </div>
        </form>
      </div>
    `;

    const modal = new MODAL({
      id: modalId,
      className: "modalUser--default",
      modalContent: modalContent,
      width: "500px",
    });

    modalInner.querySelector('[data-close-modal]').addEventListener('click', () => {
      modal.close();
    });
  }

  // --- Init ---
  renderTable();
  });
</script>