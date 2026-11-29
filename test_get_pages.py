import win32com.client
import os

word = win32com.client.Dispatch("Word.Application")
word.Visible = False

doc_path = os.path.abspath(r"e:\BRAVO\BAUST_3_II\CSE 3200 Web Engineering Project\Final\Final_project.docx")

try:
    doc = word.Documents.Open(doc_path, ReadOnly=True)
    print("Document opened successfully!")
    print("Page count:", doc.ComputeStatistics(2)) # 2 = wdStatisticPages
    
    # Check paragraphs
    wdActiveEndPageNumber = 3 # WdInformation.wdActiveEndPageNumber
    
    headings_found = []
    
    for i, p in enumerate(doc.Paragraphs):
        txt = p.Range.Text.strip()
        if not txt:
            continue
            
        # Check if heading
        prefixes = ['CHAPTER', '1.', '2.', '3.', '4.', 'REFERENCES', 'CANDIDATE', 'CERTIFICATE', 'TABLE OF']
        is_target = any(txt.startswith(pref) for pref in prefixes)
        
        if is_target:
            page_num = p.Range.Information(wdActiveEndPageNumber)
            headings_found.append((i+1, txt[:70], page_num))
            
    for item in headings_found:
        print(f"P{item[0]:3d} | Page {item[2]:2d} | {item[1]}")
        
    doc.Close(False)
finally:
    word.Quit()

