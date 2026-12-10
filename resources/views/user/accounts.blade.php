
@extends('user')

@section('content')
<div class="accounts-page">
    <div class="accounts-header">
        <div>
            <h2>Ganti Akun</h2>
            <p>Pilih akun yang ingin digunakan untuk masuk ke STUNTOVIA.</p>
        </div>
    </div>

    <div id="account-list" class="account-list"></div>

    <button type="button" class="add-account-btn" onclick="addAccount()">
        <span>＋</span> Tambah Akun
    </button>
</div>

<style>
.accounts-page {
    max-width: 850px;
    margin: 0 auto;
    color: #344b3d;
}

.accounts-header {
    margin-bottom: 24px;
}

.accounts-header h2 {
    font-size: 25px;
    font-weight: 700;
    margin: 0 0 6px;
    color: #294b38;
}

.accounts-header p {
    margin: 0;
    color: #7b8b80;
    font-size: 14px;
}

.account-list {
    display: grid;
    gap: 14px;
}

.account-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 18px 20px;
    background: #fff;
    border: 1px solid #e2eae3;
    border-radius: 14px;
    box-shadow: 0 3px 12px rgba(40, 75, 50, 0.05);
}

.account-info {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}

.account-avatar {
    width: 46px;
    height: 46px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #e7f0e8;
    color: #477653;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    font-weight: 700;
}

.account-name {
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 4px;
    color: #344b3d;
}

.account-email {
    font-size: 13px;
    color: #87958b;
    overflow-wrap: anywhere;
}

.account-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.account-actions button,
.add-account-btn {
    border: none;
    border-radius: 8px;
    padding: 9px 14px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.select-account-btn {
    background: #527d5c;
    color: white;
}

.select-account-btn:hover {
    background: #41694a;
}

.remove-account-btn {
    background: #f8eeee;
    color: #b65c5c;
}

.remove-account-btn:hover {
    background: #f2dddd;
}

.add-account-btn {
    margin-top: 20px;
    background: #e7f0e8;
    color: #477653;
    padding: 11px 17px;
}

.add-account-btn:hover {
    background: #dceadd;
}

.empty-account {
    padding: 25px;
    text-align: center;
    color: #87958b;
    background: #fff;
    border: 1px dashed #cbd9cd;
    border-radius: 12px;
}

@media (max-width: 520px) {
    .account-card {
        align-items: flex-start;
        flex-direction: column;
    }

    .account-actions {
        width: 100%;
    }

    .account-actions button {
        flex: 1;
    }
}
</style>

<script>
    function addAccount() {
    const form = document.createElement('form');

    form.method = 'POST';
    form.action = "{{ route('account.switch') }}";

    form.innerHTML = `
        <input type="hidden"
               name="_token"
               value="{{ csrf_token() }}">
    `;

    document.body.appendChild(form);
    form.submit();
}
function getAccounts() {
    try {
        const accounts = JSON.parse(
            localStorage.getItem('stuntovia-accounts') || '[]'
        );
        return Array.isArray(accounts) ? accounts : [];
    } catch {
        return [];
    }
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

function showAccounts() {
    const accounts = getAccounts();
    const list = document.getElementById('account-list');

    if (accounts.length === 0) {
        list.innerHTML = '<div class="empty-account">Belum ada akun tersimpan.</div>';
        return;
    }

    list.innerHTML = accounts.map((account, index) => `
        <div class="account-card">
            <div class="account-info">
                <div class="account-avatar">
                    ${escapeHtml((account.name || 'P').charAt(0).toUpperCase())}
                </div>
                <div>
                    <div class="account-name">${escapeHtml(account.name || 'Pengguna')}</div>
                    <div class="account-email">${escapeHtml(account.email || '')}</div>
                </div>
            </div>

            <div class="account-actions">
                <button class="select-account-btn" type="button"
                    onclick="selectAccount(${index})">Pilih Akun</button>
                <button class="remove-account-btn" type="button"
                    onclick="removeAccount(${index})">Hapus</button>
            </div>
        </div>
    `).join('');
}

function submitPost(url, data = {}) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = url;

    const csrf = document.createElement('input');
    csrf.type = 'hidden';
    csrf.name = '_token';
    csrf.value = @json(csrf_token());
    form.appendChild(csrf);

    Object.entries(data).forEach(([key, value]) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = key;
        input.value = value;
        form.appendChild(input);
    });

    document.body.appendChild(form);
    form.submit();
}

function selectAccount(index) {
    const account = getAccounts()[index];
    if (!account || !account.email) return;

    submitPost(@json(route('account.switch')), {
        email: account.email
    });
}

function addAccount() {
    submitPost(@json(route('logout')));
}

function removeAccount(index) {
    const accounts = getAccounts();
    accounts.splice(index, 1);
    localStorage.setItem('stuntovia-accounts', JSON.stringify(accounts));
    showAccounts();
}

showAccounts();
</script>
@endsection
