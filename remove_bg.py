from PIL import Image
import os

def remove_background(input_path, output_path):
    try:
        img = Image.open(input_path)
        img = img.convert("RGBA")
        datas = img.getdata()

        newData = []
        for item in datas:
            # Check if the pixel is white (or close to white)
            if item[0] > 200 and item[1] > 200 and item[2] > 200:
                newData.append((255, 255, 255, 0))  # Make it transparent
            else:
                newData.append(item)

        img.putdata(newData)
        img.save(output_path, "PNG")
        print(f"Successfully saved transparent image to {output_path}")
    except Exception as e:
        print(f"Error processing image: {e}")

input_path = "c:/xampp/htdocs/final_resi/assets/img/logo_fix.jpeg"
output_path = "c:/xampp/htdocs/final_resi/assets/img/logo_fix_transparent.png"

remove_background(input_path, output_path)
