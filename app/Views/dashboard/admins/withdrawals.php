<main class="admins-dashboard">
  <div class="container__">
    <div class="admins-dashboard__inner">
      <?php require_once('app/Views/dashboard/admins/sidebar.php'); ?>

      <section class="admins-dashboard__content">
        <h1 class="h1">Withdrawal Requests</h1>

        <div class="table-wrapper">
          <div class="table-container">
            <table id="withdrawalsTable" class="table">
              <thead class="table-header">
                <tr class="table-row">
                  <th class="table-th">ID</th>
                  <th class="table-th">Client</th>
                  <th class="table-th">Amount</th>
                  <th class="table-th">Withdrawal Address</th>
                  <th class="table-th">Date</th>
                  <th class="table-th">Status</th>
                  <th class="table-th">Actions</th>
                </tr>
              </thead>
              <tbody class="table-body">
                <!-- Data will be inserted by JavaScript -->
              </tbody>
            </table>
          </div>
        </div>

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
    overflow-x: auto;
    color: #cbd5e1;
  }
  .status-pending {
    color: #f59e0b; /* amber-500 */
    font-weight: bold;
  }
  .status-approved {
    color: #16a34a; /* green-600 */
    font-weight: bold;
  }
  .status-rejected {
    color: #ef4444; /* red-500 */
  }
  .action-form {
    display: inline-block;
    margin-right: 5px;
  }
  .action-btn-sm {
    padding: 4px 8px;
    font-size: 12px;
    border-radius: 4px;
    border: none;
    cursor: pointer;
  }
  .btn-success {
    background-color: #22c55e;
    color: white;
  }
  .btn-danger {
    background-color: #ef4444;
    color: white;
  }
</style>

<script>
  // --- Inject PHP data into JavaScript ---
  const withdrawals = <?= json_encode($withdrawals ?? []) ?>;

  // --- Pagination ---
  const rowsPerPage = 10;
  let currentPage = 1;

  const tbody = document.querySelector("#withdrawalsTable tbody");
  const pageInfo = document.querySelector("#pageInfo");
  const prevBtn = document.querySelector("#prevPage");
  const nextBtn = document.querySelector("#nextPage");

  function renderTable() {
    if (!tbody) return;
    tbody.innerHTML = "";
    const start = (currentPage - 1) * rowsPerPage;
    const end = start + rowsPerPage;
    const pageData = withdrawals.slice(start, end);

    if (pageData.length === 0) {
        const tr = document.createElement("tr");
        tr.innerHTML = `<td colspan="7" class="table-td" style="text-align: center;">No withdrawal requests found.</td>`;
        tbody.appendChild(tr);
        document.querySelector('.pagination').style.display = 'none';
        return;
    }

    document.querySelector('.pagination').style.display = 'flex';

    pageData.forEach(item => {
      const tr = document.createElement("tr");
      tr.className = 'table-row';

      let statusText, statusClass;
      switch (parseInt(item.status)) {
        case 0:
          statusText = 'Pending';
          statusClass = 'status-pending';
          break;
        case 1:
          statusText = 'Approved';
          statusClass = 'status-approved';
          break;
        case 2:
          statusText = 'Rejected';
          statusClass = 'status-rejected';
          break;
        default:
          statusText = 'Unknown';
          statusClass = '';
      }

      const actionsHtml = parseInt(item.status) === 0 ? `
        <form class="action-form" action="/admins/withdrawals/update" method="POST">
          <input type="hidden" name="withdrawal_id" value="${item.id}">
          <button type="submit" name="status" value="1" class="action-btn-sm btn-success">Approve</button>
        </form>
        <form class="action-form" action="/admins/withdrawals/update" method="POST">
          <input type="hidden" name="withdrawal_id" value="${item.id}">
          <button type="submit" name="status" value="2" class="action-btn-sm btn-danger">Reject</button>
        </form>
      ` : 'Processed';

      tr.innerHTML = `
        <td class="table-td">#${item.id}</td>
        <td class="table-td">${item.first_name} ${item.last_name}<br><small>${item.email}</small></td>
        <td class="table-td">${parseFloat(item.amount).toFixed(2)} ${item.currency}</td>
        <td class="table-td" style="word-break: break-all;">${item.withdrawal_address}</td>
        <td class="table-td">${new Date(item.created_at).toLocaleString()}</td>
        <td class="table-td"><p class="table-td__text ${statusClass}">${statusText}</p></td>
        <td class="table-td">${actionsHtml}</td>
      `;

      tbody.appendChild(tr);
    });

    if (pageInfo) {
        pageInfo.textContent = `Page ${currentPage} / ${Math.ceil(withdrawals.length / rowsPerPage)}`;
    }
    if (prevBtn) {
        prevBtn.disabled = currentPage === 1;
    }
    if (nextBtn) {
        nextBtn.disabled = end >= withdrawals.length;
    }
  }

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
        if (currentPage * rowsPerPage < withdrawals.length) {
        currentPage++;
        renderTable();
        }
    });
  }

  // --- Init ---
  renderTable();
</script>