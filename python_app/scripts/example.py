import sys
import json

def main():
    data = {
        "message": "Python connecté à Laravel 🚀",
        "args": sys.argv[1:]
    }
    print(json.dumps(data))

if __name__ == "__main__":
    main()
