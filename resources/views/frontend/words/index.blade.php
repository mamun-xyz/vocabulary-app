<!DOCTYPE html>
<html>
<head>
    <title>Vocabulary Learning</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-5xl mx-auto mt-10">

    <h1 class="text-3xl font-bold mb-6 text-center">
        📚 Vocabulary Learning App
    </h1>

    <!-- INPUT BOX -->
    <div class="bg-white p-5 rounded shadow mb-6">
        <div class="flex gap-4">
            <input type="number" id="from" placeholder="From (e.g. 100)"
                   class="border p-2 w-full rounded">

            <input type="number" id="to" placeholder="To (e.g. 150)"
                   class="border p-2 w-full rounded">

            <button onclick="loadWords()"
                    class="bg-blue-600 text-white px-6 rounded">
                Load
            </button>
        </div>
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3">#</th>
                    <th class="p-3">Word</th>
                    <th class="p-3">Pronunciation</th>
                    <th class="p-3">Meaning</th>
                    <th class="p-3">Example</th>
                </tr>
            </thead>

            <tbody id="wordTable">
                <tr>
                    <td colspan="5" class="p-5 text-center text-gray-500">
                        Enter range and click Load
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

<script>
function loadWords() {
    let from = document.getElementById('from').value;
    let to = document.getElementById('to').value;

    fetch("{{ route('home.fetch') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ from, to })
    })
    .then(res => res.json())
    .then(data => {
        let html = '';

        if (data.length === 0) {
            html = `<tr><td colspan="5" class="p-5 text-center">No words found</td></tr>`;
        } else {
            data.forEach(word => {
                html += `
                    <tr class="border-b even:bg-gray-50">
                        <td class="p-3 font-bold">${word.serial_number}</td>
                        <td class="p-3 font-bold">${word.english_word}</td>
                        <td class="p-3">${word.bengali_pronunciation ?? '-'}</td>
                        <td class="p-3">${word.bengali_meaning ?? '-'}</td>
                        <td class="p-3">${word.example_sentence ?? '-'}</td>
                    </tr>
                `;
            });
        }

        document.getElementById('wordTable').innerHTML = html;
    });
}
</script>

</body>
</html>