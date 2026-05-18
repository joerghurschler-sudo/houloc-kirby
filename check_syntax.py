with open('media/script.js', 'r') as f:
    content = f.read()

state = 0  # 0=code, 1=dq-string, 2=sq-string, 3=template, 5=comment
depth_brace = 0
depth_paren = 0
prev_ch = ''
in_line_comment = False

for i, ch in enumerate(content):
    if in_line_comment:
        if ch == '\n':
            in_line_comment = False
        prev_ch = ch
        continue
    
    if state == 0:
        if prev_ch == '/' and ch == '/':
            in_line_comment = True
        elif ch == '"':
            state = 1
        elif ch == "'":
            state = 2
        elif ch == '`':
            state = 3
        elif ch == '{':
            depth_brace += 1
        elif ch == '}':
            depth_brace -= 1
        elif ch == '(':
            depth_paren += 1
        elif ch == ')':
            depth_paren -= 1
    elif state == 1:
        if ch == '"' and prev_ch != '\\':
            state = 0
    elif state == 2:
        if ch == "'" and prev_ch != '\\':
            state = 0
    elif state == 3:
        if ch == '`' and prev_ch != '\\':
            state = 0
    
    prev_ch = ch
    
    if depth_brace < 0 or depth_paren < 0:
        line_num = content[:i].count('\n') + 1
        print(f'Line ~{line_num}: negative depth! brace={depth_brace}')
        break

lines_count = content[:i].count('\n') + 1
print(f'After char {i}, line ~{lines_count}: brace={depth_brace} paren={depth_paren}')
print(f'State: {state} (0=code, 1=dq, 2=sq, 3=tpl)')
if state != 0:
    search_char = '"' if state == 1 else ("'" if state == 2 else '`')
    start = content.rfind(search_char, 0, i)
    line_start = content[:start].count('\n') + 1
    print(f'UNCLOSED STRING starting at line ~{line_start}')
    print(f'  Context: {repr(content[max(0,start-30):start+80])}')
