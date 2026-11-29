import docx

doc = docx.Document(r"e:\BRAVO\BAUST_3_II\CSE 3200 Web Engineering Project\Final\Final_project.docx")

page = 1
heading_pages = []

for i, p in enumerate(doc.paragraphs):
    # Check if there is an explicit page break or lastRenderedPageBreak in this paragraph
    xml = p._p.xml
    # count rendered page breaks
    r_breaks = xml.count('w:lastRenderedPageBreak')
    # count explicit page breaks
    p_breaks = xml.count('w:type="page"')
    
    txt = p.text.strip()
    is_heading = any(txt.startswith(x) for x in ['CHAPTER', '1.', '2.', '3.', '4.', 'REFERENCES', 'CANDIDATE', 'CERTIFICATE', 'TABLE OF'])
    
    if is_heading:
        heading_pages.append((page, i, txt[:70]))
        
    page += r_breaks + p_breaks

print(f"Total counted breaks: estimated pages ~ {page}")
print(f"Total headings found: {len(heading_pages)}")
for pg, p_idx, t in heading_pages:
    print(f"Page {pg:2d} (P{p_idx:3d}): {t}")

