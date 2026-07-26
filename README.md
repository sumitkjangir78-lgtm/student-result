# Student Result App

A simple Dockerized Student Result Application using PHP.

## Build Docker Image

```bash
docker build -t student-result .
```

## Run Container

```bash
docker run -d -p 8080:80 --name result-app student-result
```

Open in browser:

```
http://localhost:8080
```