/*
 * GRADIN — espace administrateur
 * Même thème que le client. Login admin séparé.
 * Gère matchs, tarifs et tableau de bord des ventes.
 */
const TOKEN_KEY = "gradin_admin_token";
const SPORTS = [
  { id: "football", name: "Football" },
  { id: "basket", name: "Basket" },
  { id: "tennis", name: "Tennis" },
  { id: "ufc", name: "UFC" },
];
const STANDS = [
  { id: "nord", name: "Tribune Nord" },
  { id: "est", name: "Tribune Honneur" },
  { id: "sud", name: "Tribune Sud" },
  { id: "ouest", name: "Tribune Ouest" },
];
const DEFAULT_PRICE = { nord: 100, est: 350, sud: 100, ouest: 180, vip: 900 };
const BLOCKS = [
  { id: "A" }, { id: "B" }, { id: "C" }, { id: "D" },
];
const ROWS = 8;
const COLS = 12;
const SEATS_PER_SECTOR = BLOCKS.length * ROWS * COLS;
const VENUES = {
  mohammed: { sectors: { nord: 32, sud: 32, ouest: 26, est: 26 } },
  bernabeu: { sectors: { nord: 58, sud: 58, ouest: 50, est: 50 } },
  salle: { sectors: { nord: 8, sud: 8, ouest: 6, est: 6 } },
  court: { sectors: { nord: 4, sud: 4, ouest: 3, est: 3 } },
  octogone: { sectors: { nord: 8, sud: 8, ouest: 8, est: 8 } },
};

let matches = [];
const state = {
  screen: "auth",
  user: null,
  token: localStorage.getItem(TOKEN_KEY) || "",
  sport: "football",
  notice: "",
  draftId: "",
  boardFocus: "all",
  ledger: null,
  prices: {
    football: { ...DEFAULT_PRICE },
    basket: { ...DEFAULT_PRICE },
    tennis: { ...DEFAULT_PRICE },
    ufc: { ...DEFAULT_PRICE },
  },
};

const app = document.getElementById("app");

function esc(value) {
  return String(value ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;");
}

function setSession(token, user) {
  state.token = token || "";
  state.user = user || null;
  if (token) localStorage.setItem(TOKEN_KEY, token);
  else localStorage.removeItem(TOKEN_KEY);
}

async function api(path, options = {}) {
  const headers = {
    "Content-Type": "application/json",
    ...(options.headers || {}),
  };
  if (state.token) headers.Authorization = `Bearer ${state.token}`;
  const res = await fetch(path, { ...options, headers });
  const data = await res.json().catch(() => ({}));
  if (!res.ok) throw new Error(data.error || "Le serveur n'a pas répondu.");
  return data;
}

function matchById(id) {
  return matches.find((m) => m.id === id);
}

function visibleMatches() {
  return matches.filter((m) => (m.sport || "football") === state.sport);
}

function priceFor(sport, standId) {
  const table = state.prices[sport] || DEFAULT_PRICE;
  const value = Number(table[standId]);
  return Number.isFinite(value) ? value : DEFAULT_PRICE[standId] || 0;
}

function sportMeta(id) {
  const map = {
    football: { crumb: "Football", tag: "Botola", place: "Stade Mohammed V · Casablanca" },
    basket: { crumb: "Basket", tag: "Nationale 1", place: "Salle Ibn Yassine · Rabat" },
    tennis: { crumb: "Tennis", tag: "Circuit", place: "Court Central · Casablanca" },
    ufc: { crumb: "UFC", tag: "Fight Night", place: "Octogone · Casablanca" },
  };
  return map[id] || map.football;
}

function venueOf(match) {
  const place = (match?.place || "").toLowerCase();
  if (place.includes("bernab")) return VENUES.bernabeu;
  if ((match?.sport || state.sport) === "basket") return VENUES.salle;
  if ((match?.sport || state.sport) === "tennis") return VENUES.court;
  if ((match?.sport || state.sport) === "ufc") return VENUES.octogone;
  return VENUES.mohammed;
}

function sectorTotal(standId, match) {
  return venueOf(match).sectors[standId] || 0;
}

function seatKey(standId, sector, block, row, col) {
  return `${standId}:${sector}:${block}:${row}:${col}`;
}

function dh(value) {
  return new Intl.NumberFormat("fr-FR").format(value);
}

function ticketPrice(row) {
  if (row.price != null) return Number(row.price);
  const sport = matchById(row.matchId)?.sport || "football";
  return priceFor(sport, row.vip ? "vip" : row.standId);
}

async function loadMatches() {
  matches = await api("/api/matches");
}

async function loadPrices() {
  try {
    const catalog = await api("/api/prices");
    state.prices = { ...state.prices, ...catalog };
  } catch (error) {
    state.notice = state.notice || "Prix locaux.";
  }
}

function topbar(crumb) {
  return `
    <header class="topbar">
      <button class="back" data-act="home" type="button">← Accueil admin</button>
      <span>${esc(crumb)}</span>
      <span class="user-chip">${esc(state.user?.name || "Admin")}</span>
    </header>
  `;
}

function renderAuth() {
  return `
    <section class="screen intro auth-screen">
      <div class="park preview">
        <div class="world">
          <img class="is-on" src="assets/stadium.jpg" alt="Stade" draggable="false" />
        </div>
        <p class="venue-name in">Administration</p>
      </div>
      <div class="sheet">
        <p class="eyebrow">Gradin Admin</p>
        <h1>Connexion</h1>
        <p class="lede">Gérez les matchs, les tarifs et les ventes. Même thème que l’espace client.</p>
        ${state.notice ? `<p class="notice">${esc(state.notice)}</p>` : ""}
        <form class="match-form auth-form" onsubmit="return false">
          <label>E-mail<input id="a-email" type="email" value="admin@gradin.ma" autocomplete="username" /></label>
          <label>Mot de passe<input id="a-password" type="password" placeholder="8 caractères minimum" autocomplete="current-password" /></label>
          <div class="done-actions">
            <button class="solid" data-act="login" type="button">Se connecter</button>
            <a class="ghost" href="/">Espace client</a>
          </div>
        </form>
      </div>
    </section>
  `;
}

function renderHome() {
  return `
    <section class="screen admin">
      <div class="admin-wrap">
        <div class="sheet-links user-bar">
          <span class="user-chip">${esc(state.user?.name || "Admin")}</span>
          <button class="text-link" data-act="logout">Déconnexion</button>
          <a class="text-link" href="/">Voir le site client</a>
        </div>
        <p class="eyebrow">Espace administrateur</p>
        <h1>Pilotage GRADIN</h1>
        <p class="lede">Choisissez un sport, puis gérez les matchs et les tarifs, ou ouvrez le tableau de bord des ventes.</p>
        ${state.notice ? `<p class="notice">${esc(state.notice)}</p>` : ""}
        <div class="sports admin-sports">
          ${SPORTS.map((sport) => `
            <button class="sport-card open" data-act="sport" data-id="${sport.id}">
              <span class="mark">${esc(sport.name.slice(0, 1))}</span>
              <span><strong>${esc(sport.name)}</strong><br><em>Matchs & prix</em></span>
            </button>
          `).join("")}
        </div>
        <div class="done-actions" style="justify-content:flex-start;margin-top:28px;">
          <button class="solid" data-act="board">Tableau de bord</button>
        </div>
      </div>
    </section>
  `;
}

function renderAdmin() {
  const editing = matches.find((match) => match.id === state.draftId);
  const meta = sportMeta(state.sport);
  const draft = editing || {
    id: "",
    tag: meta.tag,
    home: "",
    away: "",
    when: "",
    place: meta.place,
  };
  return `
    <section class="screen admin">
      ${topbar(meta.crumb)}
      <div class="admin-wrap">
        <p class="eyebrow">Base de données</p>
        <div class="sheet-links">
          <button class="text-link" data-act="board">Tableau de bord</button>
          <button class="text-link" data-act="home">Changer de sport</button>
        </div>
        <h1>${editing ? "Modifier le match" : "Nouveau match"}</h1>
        ${state.notice ? `<p class="notice">${esc(state.notice)}</p>` : ""}
        <form class="match-form price-form" onsubmit="return false">
          <p class="eyebrow">Prix des billets · ${esc(meta.crumb)}</p>
          <div class="price-grid">
            ${[...STANDS.map((stand) => ({ id: stand.id, name: stand.name })), { id: "vip", name: "Loge VIP" }].map((row) => `
              <label>${esc(row.name)}
                <input id="p-${row.id}" type="number" min="0" step="1" value="${priceFor(state.sport, row.id)}" />
              </label>
            `).join("")}
          </div>
          <button class="solid" data-act="save-prices" type="button">Enregistrer les prix</button>
        </form>
        <form class="match-form" onsubmit="return false">
          <input id="m-id" type="hidden" value="${esc(draft.id)}" />
          <label>Compétition<input id="m-tag" value="${esc(draft.tag)}" /></label>
          <label>Équipe domicile<input id="m-home" value="${esc(draft.home)}" placeholder="Nom de l'équipe" /></label>
          <label>Équipe extérieur<input id="m-away" value="${esc(draft.away)}" placeholder="Nom de l'équipe" /></label>
          <label>Date et heure<input id="m-when" value="${esc(draft.when)}" placeholder="Jour · heure" /></label>
          <label>Stade<input id="m-place" value="${esc(draft.place)}" /></label>
          <div class="done-actions">
            <button class="solid" data-act="save-match" type="button">${editing ? "Enregistrer" : "Créer le match"}</button>
            ${editing ? `<button class="ghost" data-act="new-match" type="button">Annuler</button>` : ""}
          </div>
        </form>
        <div class="admin-list">
          ${visibleMatches().map((match) => `
            <article class="admin-row">
              <div>
                <span class="tag">${esc(match.tag)}</span>
                <strong>${esc(match.home)} — ${esc(match.away)}</strong>
                <em>${esc(match.when)} · ${esc(match.place)}</em>
              </div>
              <div>
                <button class="ghost" data-act="edit-match" data-id="${esc(match.id)}" type="button">Modifier</button>
                <button class="ghost danger" data-act="delete-match" data-id="${esc(match.id)}" type="button">Supprimer</button>
              </div>
            </article>
          `).join("")}
        </div>
      </div>
    </section>
  `;
}

function inventory(booked, standId, match) {
  const sectors = sectorTotal(standId, match);
  const capacity = sectors * SEATS_PER_SECTOR;
  let taken = 0;
  booked.forEach((key) => {
    if (key.startsWith(`${standId}:`)) taken++;
  });
  return { capacity, free: capacity - taken, taken };
}

function boardFigures() {
  const scope = state.boardFocus !== "all" && matchById(state.boardFocus)
    ? matches.filter((m) => m.id === state.boardFocus)
    : matches;
  const ids = new Set(scope.map((m) => m.id));
  const rows = (state.ledger || []).filter((row) => ids.has(row.matchId));
  let revenue = 0;
  let sold = 0;
  rows.forEach((row) => {
    sold += 1;
    revenue += ticketPrice(row);
  });
  let capacity = 0;
  scope.forEach((match) => {
    STANDS.forEach((stand) => {
      capacity += sectorTotal(stand.id, match) * SEATS_PER_SECTOR;
    });
  });
  return { revenue, sold, free: Math.max(0, capacity - sold), capacity, rows, scope };
}

function renderBoard() {
  const figures = boardFigures();
  return `
    <section class="screen board">
      ${topbar("Tableau de bord")}
      <div class="board-wrap">
        <div class="board-head">
          <div>
            <p class="eyebrow">Ventes</p>
            <h1>Tableau de bord</h1>
            <p class="lede">Chiffre d’affaires et places vendues, même ambiance visuelle que le site client.</p>
          </div>
          <button class="ghost" data-act="board-refresh">Actualiser</button>
        </div>
        ${state.notice ? `<p class="notice">${esc(state.notice)}</p>` : ""}
        <div class="board-stats">
          <article><em>CA</em><strong>${dh(figures.revenue)} <small>DH</small></strong></article>
          <article><em>Vendues</em><strong>${dh(figures.sold)}</strong></article>
          <article><em>Restantes</em><strong>${dh(figures.free)}</strong></article>
          <article><em>Capacité</em><strong>${dh(figures.capacity)}</strong></article>
        </div>
        <div class="board-filters">
          <button class="ghost ${state.boardFocus === "all" ? "on" : ""}" data-act="board-focus" data-id="all">Tous</button>
          ${matches.map((match) => `
            <button class="ghost ${state.boardFocus === match.id ? "on" : ""}" data-act="board-focus" data-id="${esc(match.id)}">${esc(match.home)} — ${esc(match.away)}</button>
          `).join("")}
        </div>
        <div class="admin-list">
          ${figures.rows.length === 0 ? `<p class="lede">Aucune vente pour ce filtre.</p>` : figures.rows.map((row) => {
            const match = matchById(row.matchId);
            return `
              <article class="admin-row">
                <div>
                  <span class="tag">${esc(row.code)}</span>
                  <strong>${esc(match ? `${match.home} — ${match.away}` : row.matchId)}</strong>
                  <em>${esc(row.standId)} · ${esc(row.sector)}/${esc(row.block)} · R${esc(row.row)} S${esc(row.col)} · ${ticketPrice(row)} DH</em>
                </div>
              </article>
            `;
          }).join("")}
        </div>
      </div>
    </section>
  `;
}

function render() {
  const view = {
    auth: renderAuth,
    home: renderHome,
    admin: renderAdmin,
    board: renderBoard,
  }[state.screen];
  app.innerHTML = view();
}

async function login() {
  const email = document.getElementById("a-email")?.value.trim() || "";
  const password = document.getElementById("a-password")?.value || "";
  try {
    const data = await api("/api/admin/login", { method: "POST", body: JSON.stringify({ email, password }) });
    setSession(data.token, data.user);
    state.notice = "";
    state.screen = "home";
    await Promise.all([loadMatches(), loadPrices()]);
    render();
  } catch (error) {
    state.notice = error.message;
    render();
  }
}

async function logout() {
  try {
    if (state.token) await api("/api/admin/logout", { method: "POST", body: "{}" });
  } catch (error) { /* ignore */ }
  setSession("", null);
  state.screen = "auth";
  state.notice = "";
  render();
}

function readDraft() {
  return {
    id: document.getElementById("m-id").value,
    tag: document.getElementById("m-tag").value.trim(),
    home: document.getElementById("m-home").value.trim(),
    away: document.getElementById("m-away").value.trim(),
    when: document.getElementById("m-when").value.trim(),
    place: document.getElementById("m-place").value.trim(),
    sport: state.sport || "football",
  };
}

async function savePrices() {
  const sport = state.sport || "football";
  const prices = {};
  for (const id of ["nord", "est", "sud", "ouest", "vip"]) {
    prices[id] = Number(document.getElementById(`p-${id}`).value);
  }
  try {
    state.prices = await api("/api/prices", { method: "PUT", body: JSON.stringify({ sport, prices }) });
    state.notice = "Prix enregistrés pour ce sport.";
  } catch (error) {
    state.notice = error.message;
  }
  render();
}

async function saveMatch() {
  const draft = readDraft();
  try {
    if (draft.id) {
      await api(`/api/matches/${encodeURIComponent(draft.id)}`, { method: "PUT", body: JSON.stringify(draft) });
    } else {
      await api("/api/matches", { method: "POST", body: JSON.stringify(draft) });
    }
    state.draftId = "";
    state.notice = "Match enregistré.";
    await loadMatches();
  } catch (error) {
    state.notice = error.message;
  }
  render();
}

async function deleteMatch(id) {
  const match = matchById(id);
  const label = match ? `${match.home} — ${match.away}` : "ce match";
  if (!window.confirm(`Supprimer ${label} ? Les billets liés seront aussi effacés.`)) return;
  try {
    await api(`/api/matches/${encodeURIComponent(id)}`, { method: "DELETE" });
    if (state.draftId === id) state.draftId = "";
    state.notice = "Match supprimé.";
    await loadMatches();
  } catch (error) {
    state.notice = error.message;
  }
  render();
}

async function openBoard() {
  state.screen = "board";
  state.notice = "";
  render();
  try {
    state.ledger = await api("/api/reservations");
  } catch (error) {
    state.notice = error.message;
    state.ledger = [];
  }
  render();
}

app.addEventListener("click", (event) => {
  const target = event.target.closest("[data-act]");
  if (!target || target.disabled) return;
  const act = target.dataset.act;
  if (act === "login") return login();
  if (act === "logout") return logout();
  if (act === "home") {
    state.screen = "home";
    state.notice = "";
    return render();
  }
  if (act === "sport") {
    state.sport = target.dataset.id;
    state.draftId = "";
    state.notice = "";
    state.screen = "admin";
    return loadMatches().then(render);
  }
  if (act === "board") return openBoard();
  if (act === "board-refresh") return openBoard();
  if (act === "board-focus") {
    state.boardFocus = target.dataset.id;
    return render();
  }
  if (act === "new-match") {
    state.draftId = "";
    state.notice = "";
    return render();
  }
  if (act === "edit-match") {
    state.draftId = target.dataset.id;
    state.notice = "";
    return render();
  }
  if (act === "save-match") return saveMatch();
  if (act === "save-prices") return savePrices();
  if (act === "delete-match") return deleteMatch(target.dataset.id);
});

async function boot() {
  if (!state.token) {
    state.screen = "auth";
    render();
    return;
  }
  try {
    const data = await api("/api/admin/me");
    state.user = data.user;
    state.screen = "home";
    await Promise.all([loadMatches(), loadPrices()]);
    render();
  } catch (error) {
    setSession("", null);
    state.screen = "auth";
    render();
  }
}

boot();
