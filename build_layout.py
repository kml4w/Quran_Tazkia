
import re
with open('doc/prototype/al_quran.html', 'r', encoding='utf-8') as f:
    html = f.read()

# Replace all view sections with @yield('content')
# Find <main ...> and replace everything inside it with @yield('content')
main_pattern = re.compile(r'(<main[^>]*>).*?(</main>)', re.DOTALL)
layout = main_pattern.sub(r'\1\n        @yield(\'content\')\n    \2', html)

# The prototype has a massive javascript block at the bottom containing dummy data.
# We should probably keep the theme toggle and sidebar toggle but remove the dummy data arrays.
# Let's write the layout file first.
with open('resources/views/layouts/app.blade.php', 'w', encoding='utf-8') as out:
    out.write(layout)

