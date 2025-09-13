import sys
import json
import os
import textract
import pytesseract
from collections import defaultdict

def extract_text(file_path):
    print(f"Starting text extraction for file: {file_path}")

    # Try textract first
    try:
        text = textract.process(file_path).decode('utf-8').strip()
        if text:
            print("Text extracted using textract.")
            return text
        print("No text extracted via textract, switching to OCR fallback.")
    except Exception as e:
        print(f"Textract error: {e}")

    # OCR fallback
    try:
        from pdf2image import convert_from_path
        from PIL import Image

        # Set tesseract cmd path for Windows if needed (update the path accordingly):
        # pytesseract.pytesseract.tesseract_cmd = r'C:\Program Files\Tesseract-OCR\tesseract.exe'

        if file_path.lower().endswith('.pdf'):
            # Convert PDF pages to images
            print("File is PDF, converting pages to images for OCR.")
            pages = convert_from_path(file_path)  # add poppler_path param if needed
            text = ""
            for i, page in enumerate(pages):
                page_text = pytesseract.image_to_string(page)
                print(f"Extracted text from page {i+1} using OCR.")
                text += page_text + "\n"
            if text.strip():
                return text.strip()
        else:
            # For image files
            print("File is an image, running OCR directly.")
            image = Image.open(file_path)
            text = pytesseract.image_to_string(image).strip()
            if text:
                return text
    except Exception as e:
        print(f"OCR fallback error: {e}")

    # If everything fails
    print("Failed to extract text by any method.")
    return ""

def simple_resume_parser(text):
    keywords = ['Skills', 'Education', 'Experience', 'Projects', 'Contact']
    result = defaultdict(str)
    lines = text.splitlines()
    current_section = None
    for line in lines:
        line_strip = line.strip()
        if line_strip in keywords:
            current_section = line_strip
            continue
        if current_section:
            result[current_section] += line_strip + " "
    return dict(result)

if __name__ == "__main__":
    try:
        if len(sys.argv) < 2:
            print(json.dumps({"error": "No file provided"}))
            sys.exit(1)

        file_path = sys.argv[1]
        if not os.path.isfile(file_path):
            print(json.dumps({"error": "File does not exist"}))
            sys.exit(1)

        extracted_text = extract_text(file_path)

        if not extracted_text.strip():
            print(json.dumps({"error": "Could not extract text from file"}))
            sys.exit(1)

        parsed_data = simple_resume_parser(extracted_text)
        print(json.dumps(parsed_data))

    except Exception as e:
        print(json.dumps({"error": str(e)}))
        sys.exit(1)
