const API_BASE_URL = 'https://rickandmortyapi.com/api';
let currentPage = 1;
let currentFilters = {
    name: '',
    status: '',
    gender: ''
};

const elements = {
    searchInput: document.getElementById('searchInput'),
    statusFilter: document.getElementById('statusFilter'),
    genderFilter: document.getElementById('genderFilter'),
    searchBtn: document.getElementById('searchBtn'),
    charactersGrid: document.getElementById('charactersGrid'),
    prevBtn: document.getElementById('prevBtn'),
    nextBtn: document.getElementById('nextBtn'),
    pageInfo: document.getElementById('pageInfo'),
    infoText: document.getElementById('infoText'),
    modal: document.getElementById('modal'),
    modalBody: document.getElementById('modalBody'),
    closeModal: document.querySelector('.close')
};

async function fetchCharacters(page = 1) {
    try {
        elements.infoText.textContent = 'Loading characters...';
        
        const params = new URLSearchParams({
            page: page
        });
        
        if (currentFilters.name) params.append('name', currentFilters.name);
        if (currentFilters.status) params.append('status', currentFilters.status);
        if (currentFilters.gender) params.append('gender', currentFilters.gender);
        
        const response = await fetch(`${API_BASE_URL}/character?${params}`);
        
        if (!response.ok) {
            if (response.status === 404) {
                throw new Error('No characters found matching your criteria');
            }
            throw new Error('Failed to fetch characters');
        }
        
        const data = await response.json();
        displayCharacters(data.results);
        updatePagination(data.info);
        updateInfoText(data.info);
        
    } catch (error) {
        showError(error.message);
    }
}

function displayCharacters(characters) {
    elements.charactersGrid.innerHTML = '';
    
    characters.forEach(character => {
        const card = createCharacterCard(character);
        elements.charactersGrid.appendChild(card);
    });
}

function createCharacterCard(character) {
    const card = document.createElement('div');
    card.className = 'character-card';
    card.onclick = () => showCharacterDetails(character.id);
    
    const statusClass = `status-${character.status.toLowerCase()}`;
    
    card.innerHTML = `
        <img src="${character.image}" alt="${character.name}">
        <div class="character-info">
            <div class="character-name">${character.name}</div>
            <div class="character-detail">
                <span class="status-indicator ${statusClass}"></span>
                <span>${character.status} - ${character.species}</span>
            </div>
            <div class="character-detail">
                <strong>Gender:</strong> ${character.gender}
            </div>
            <div class="character-detail">
                <strong>Origin:</strong> ${character.origin.name}
            </div>
        </div>
    `;
    
    return card;
}

async function showCharacterDetails(characterId) {
    try {
        const response = await fetch(`${API_BASE_URL}/character/${characterId}`);
        if (!response.ok) throw new Error('Failed to fetch character details');
        
        const character = await response.json();
        
        const episodeNumbers = character.episode.slice(0, 5).map(url => {
            const parts = url.split('/');
            return parts[parts.length - 1];
        });
        
        const statusClass = `status-${character.status.toLowerCase()}`;
        
        elements.modalBody.innerHTML = `
            <div class="modal-header">
                <img src="${character.image}" alt="${character.name}">
            </div>
            <div class="modal-body">
                <h2 class="modal-title">${character.name}</h2>
                
                <div class="modal-section">
                    <h3>Status</h3>
                    <p>
                        <span class="status-indicator ${statusClass}"></span>
                        ${character.status} - ${character.species}
                    </p>
                </div>
                
                <div class="modal-section">
                    <h3>Personal Information</h3>
                    <p><strong>Gender:</strong> ${character.gender}</p>
                    <p><strong>Type:</strong> ${character.type || 'Unknown'}</p>
                </div>
                
                <div class="modal-section">
                    <h3>Location</h3>
                    <p><strong>Origin:</strong> ${character.origin.name}</p>
                    <p><strong>Last known location:</strong> ${character.location.name}</p>
                </div>
                
                <div class="modal-section">
                    <h3>Episodes</h3>
                    <p>Appeared in ${character.episode.length} episode(s)</p>
                    <div class="episode-list">
                        ${episodeNumbers.map(num => `<span class="episode-badge">EP ${num}</span>`).join('')}
                        ${character.episode.length > 5 ? `<span class="episode-badge">+${character.episode.length - 5} more</span>` : ''}
                    </div>
                </div>
            </div>
        `;
        
        elements.modal.style.display = 'block';
        
    } catch (error) {
        alert('Failed to load character details: ' + error.message);
    }
}

function updatePagination(info) {
    currentPage = info.pages > 0 ? Math.min(currentPage, info.pages) : 1;
    
    elements.prevBtn.disabled = !info.prev;
    elements.nextBtn.disabled = !info.next;
    elements.pageInfo.textContent = `Page ${currentPage} of ${info.pages}`;
}

function updateInfoText(info) {
    elements.infoText.textContent = `Showing ${info.count} character(s)`;
}

function showError(message) {
    elements.charactersGrid.innerHTML = `
        <div class="error" style="grid-column: 1 / -1;">
            <h2>Oops!</h2>
            <p>${message}</p>
        </div>
    `;
    elements.infoText.textContent = '';
    elements.prevBtn.disabled = true;
    elements.nextBtn.disabled = true;
    elements.pageInfo.textContent = 'Page 0 of 0';
}

function handleSearch() {
    currentFilters.name = elements.searchInput.value.trim();
    currentFilters.status = elements.statusFilter.value;
    currentFilters.gender = elements.genderFilter.value;
    currentPage = 1;
    fetchCharacters(currentPage);
}

elements.searchBtn.addEventListener('click', handleSearch);

elements.searchInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
        handleSearch();
    }
});

elements.prevBtn.addEventListener('click', () => {
    if (currentPage > 1) {
        currentPage--;
        fetchCharacters(currentPage);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
});

elements.nextBtn.addEventListener('click', () => {
    currentPage++;
    fetchCharacters(currentPage);
    window.scrollTo({ top: 0, behavior: 'smooth' });
});

elements.closeModal.addEventListener('click', () => {
    elements.modal.style.display = 'none';
});

window.addEventListener('click', (e) => {
    if (e.target === elements.modal) {
        elements.modal.style.display = 'none';
    }
});

fetchCharacters(currentPage);
