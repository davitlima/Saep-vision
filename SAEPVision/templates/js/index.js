const $ = (id) => document.getElementById(id);

const loginModal = new bootstrap.Modal($('loginModal'));
const uploadModal = new bootstrap.Modal($('uploadModal'));
const sideMenu = new bootstrap.Offcanvas($('sideMenu'));

let currentUser = null;
let currentPhotographer = null; // id do fotógrafo filtrado (busca ou "Suas publicações")

async function request(url, options = {}) {
  const response = await fetch(url, options);
  let data = {};
  try {
    data = await response.json();
  } catch (error) {
    data = { message: 'Resposta inválida do servidor.' };
  }
  return { ok: response.ok, data: data };
}

function showToast(text, isError) {
  Toastify({
    text: text,
    duration: 3000,
    gravity: 'bottom',
    position: 'right',
    close: true,
    stopOnFocus: true,
    style: { background: isError ? 'hsl(6, 78%, 57%)' : '#000' }
  }).showToast();
}


function renderUser() {
  const logged = currentUser !== null;

  $('btnOpenLogin').hidden = logged;

  // d-flex do Bootstrap ignora o atributo hidden, por isso alternamos as classes
  $('userLogged').classList.toggle('d-none', !logged);
  $('userLogged').classList.toggle('d-flex', logged);

  if (logged) {
    $('userName').textContent = currentUser.name;
    $('userPhoto').src = currentUser.photo;

    const isPhotographer = currentUser.type === 'fotografo';
    $('btnProfile').disabled = !isPhotographer; // usuário comum: botão desabilitado
    $('btnNewPhoto').hidden = !isPhotographer;
  }
}

async function loadSession() {
  const result = await request('Api/session.php');
  currentUser = result.data.user;
  renderUser();
}

function drawGallery(publications) {
  const gallery = $('gallery');
  gallery.innerHTML = '';

  if (publications.length === 0) {
    gallery.innerHTML = '<p class="text-center py-5">Nenhuma publicação encontrada.</p>';
    return;
  }

  publications.forEach((publication) => {
    const col = document.createElement('div');
    col.className = 'col-12 col-md-6 col-lg-4';

    const card = document.createElement('article');
    card.className = 'photoCard rounded-2';

    const img = document.createElement('img');
    img.src = publication.photo;
    img.alt = publication.title;

    const info = document.createElement('div');
    info.className = 'd-flex justify-content-between align-items-center gap-2 p-3';

    const text = document.createElement('div');
    const title = document.createElement('strong');
    title.textContent = publication.title;
    const subtitle = document.createElement('small');
    subtitle.className = 'd-block';
    subtitle.textContent = publication.place + ' • ' + publication.author;
    text.append(title, subtitle);

    const actions = document.createElement('div');
    actions.className = 'd-flex align-items-center gap-2';

    // lixeira apenas nas publicações do próprio fotógrafo logado
    if (currentUser && currentUser.id == publication.author_id && currentUser.type === 'fotografo') {
      const btnDelete = document.createElement('button');
      btnDelete.type = 'button';
      btnDelete.className = 'btnDelete';
      btnDelete.setAttribute('aria-label', 'Excluir publicação');
      btnDelete.innerHTML = '<i class="ico icoTrash"></i>';
      btnDelete.addEventListener('click', () => deletePublication(publication.id));
      actions.append(btnDelete);
    }

    const btnLike = document.createElement('button');
    btnLike.type = 'button';
    btnLike.className = 'btnLike' + (publication.liked ? ' liked' : '');
    btnLike.setAttribute('aria-label', 'Curtir');
    btnLike.innerHTML = '<i class="ico icoHeart"></i><span></span>';
    btnLike.querySelector('span').textContent = publication.likes;
    btnLike.addEventListener('click', () => toggleLike(publication.id, btnLike));
    actions.append(btnLike);

    info.append(text, actions);
    card.append(img, info);
    col.append(card);
    gallery.append(col);
  });
}

async function loadPublications() {
  let url = 'Api/publications.php';
  if (currentPhotographer) {
    url += '?photographer=' + currentPhotographer;
  }

  const result = await request(url);
  drawGallery(result.data.publications || []);
}

async function toggleLike(id, button) {
  if (!currentUser) {
    loginModal.show();
    return;
  }

  const form = new FormData();
  form.append('id', id);

  const result = await request('Api/like.php', { method: 'POST', body: form });
  if (!result.ok) {
    showToast(result.data.message, true);
    return;
  }

  button.classList.toggle('liked', result.data.liked);
  button.querySelector('span').textContent = result.data.likes;

  loadProfile(false); // mantém o total de Likes do menu lateral atualizado
}


async function searchPhotographer() {
  const name = $('searchInput').value.trim();
  $('searchError').textContent = '';

  if (name === '') {
    currentPhotographer = null;
    loadPublications();
    return;
  }

  if (!/^[\p{L}\p{N}_ .-]{1,100}$/u.test(name)) {
    $('searchError').textContent = 'Formato inválido (exemplo: fotografo1)';
    return;
  }

  const result = await request('Api/search.php?name=' + encodeURIComponent(name));
  if (!result.ok) {
    $('searchError').textContent = result.data.message;
    return;
  }

  currentPhotographer = result.data.photographer.id;
  drawGallery(result.data.publications);
}

$('btnSearch').addEventListener('click', searchPhotographer);
$('searchInput').addEventListener('keydown', (event) => {
  if (event.key === 'Enter') searchPhotographer();
});

const validEmail = (email) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

$('btnOpenLogin').addEventListener('click', () => {
  $('loginForm').reset();
  $('emailError').textContent = '';
  $('passwordError').textContent = '';
  $('loginError').textContent = '';
  loginModal.show();
});

$('loginForm').addEventListener('submit', async (event) => {
  event.preventDefault();

  const email = $('loginEmail').value.trim();
  const password = $('loginPassword').value;

  $('emailError').textContent = validEmail(email) ? '' : 'E-mail inválido ou vazio';
  $('passwordError').textContent = password === '' ? 'A senha é obrigatória e não pode estar vazia' : '';
  $('loginError').textContent = '';

  if (!validEmail(email) || password === '') return;

  const form = new FormData();
  form.append('email', email);
  form.append('password', password);

  const result = await request('Api/login.php', { method: 'POST', body: form });
  if (!result.ok) {
    $('loginError').textContent = result.data.message;
    return;
  }

  currentUser = result.data.user;
  loginModal.hide(); // o modal fecha automaticamente
  renderUser(); // interface atualizada sem recarregar a página
  loadPublications();
});


$('btnLogout').addEventListener('click', async () => {
  await request('Api/logout.php');
  window.location.href = 'index.php'; // redireciona para a página inicial
});


async function loadProfile(openMenu) {
  if (!currentUser || currentUser.type !== 'fotografo') return;

  const result = await request('Api/profile.php');
  if (!result.ok) return;

  $('profilePhoto').src = result.data.photo;
  $('profileName').textContent = result.data.name;
  $('profileLikes').textContent = result.data.likes;
  $('profilePublications').textContent = result.data.publications;

  if (openMenu) sideMenu.show();
}

$('btnProfile').addEventListener('click', () => loadProfile(true));

$('btnMyPublications').addEventListener('click', () => {
  currentPhotographer = currentUser.id;
  loadPublications(); // carrega as publicações do usuário logado
});


$('btnNewPhoto').addEventListener('click', () => {
  $('uploadForm').reset();
  $('uploadError').textContent = '';
  uploadModal.show();
});

$('uploadForm').addEventListener('submit', async (event) => {
  event.preventDefault();

  const title = $('photoTitle').value.trim();
  const place = $('photoPlace').value.trim();
  const photo = $('photoFile').files[0];

  if (title === '') { $('uploadError').textContent = 'O título da imagem é obrigatório'; return; }
  if (place === '') { $('uploadError').textContent = 'O local é obrigatório'; return; }
  if (!photo) { $('uploadError').textContent = 'Selecione uma imagem'; return; }

  const form = new FormData();
  form.append('title', title);
  form.append('place', place);
  form.append('photo', photo);

  const result = await request('Api/upload.php', { method: 'POST', body: form });
  if (!result.ok) {
    $('uploadError').textContent = result.data.message;
    return;
  }

  uploadModal.hide();
  showToast(result.data.message, false);
  loadPublications();
  loadProfile(false);
});


async function deletePublication(id) {
  if (!confirm('Excluir esta publicação?')) return;

  const form = new FormData();
  form.append('id', id);

  const result = await request('Api/delete.php', { method: 'POST', body: form });
  showToast(result.data.message, !result.ok);

  if (result.ok) {
    loadPublications();
    loadProfile(false);
  }
}


(async function start() {
  await loadSession();
  loadPublications();
})();
