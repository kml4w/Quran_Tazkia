import gzip

try:
    with gzip.open('C:/Users/tazkia1/Herd/aplikasi-tazkia/doc/quran_20260822_160706 (1).sql.gz', 'rt', encoding='utf-8') as f:
        tables = []
        current_table = None
        create_statement = []
        
        for line in f:
            if line.startswith('CREATE TABLE'):
                parts = line.split('')
                if len(parts) >= 3:
                    current_table = parts[1]
                else:
                    current_table = line.split()[2].replace('', '')
                tables.append(current_table)
                create_statement.append(line.strip())
            elif current_table and line.strip().endswith(';'):
                create_statement.append(line.strip())
                print('\n--- Table: ' + current_table + ' ---')
                print('\n'.join(create_statement))
                current_table = None
                create_statement = []
            elif current_table:
                create_statement.append(line.strip())
                
        print('\nTotal Tables:', len(tables))
except Exception as e:
    print('Error:', e)
