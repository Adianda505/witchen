console.log('Search JS Loaded');
const search = document.getElementById('search');
const suggestions = document.getElementById('suggestions');

if (search) {
    search.addEventListener('keyup', function () {
        console.log("Mengetik:", this.value);
        let keyword = this.value;

        if (keyword.length < 1) {
            suggestions.classList.add('hidden');
            suggestions.innerHTML = '';
            return;
        }

        fetch(`/search-product?keyword=${keyword}`)
            .then(res => res.json())
            .then(data => {

                suggestions.innerHTML = '';

                if (data.length == 0) {
                    suggestions.classList.add('hidden');
                    return;
                }

                data.forEach(item => {
                    suggestions.innerHTML += `
    <a href="/produk/${item.id}"
       class="flex items-center gap-2 px-4 py-3 hover:bg-gray-100 border-b last:border-b-0">

        <svg xmlns="http://www.w3.org/2000/svg"
            class="w-4 h-4 text-gray-400"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor">

            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0
                  7 7 0 0114 0z"/>
        </svg>

        <span>${item.nama_produk}</span>
    </a>
`;
                });

                suggestions.classList.remove('hidden');
            });

    });
}