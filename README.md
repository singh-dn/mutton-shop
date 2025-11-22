<h1># 🐐 SUPER MUTTON SHOP — DevOps Project (Docker + Kubernetes + Helm + CI/CD)</h1>

This project contains the **complete end‑to‑end DevOps pipeline** for deploying the *SUPER MUTTON SHOP* PHP application using:

* **Docker** (containerization)
* **Minikube / Kubernetes** (or any cluster)
* **Helm** (package management)
* **GitHub Actions (CI/CD)**
* **Docker Hub** (image registry)

This README explains the full workflow, architecture, commands, and includes diagrams.

---

# 📌 Project Overview

This project takes a PHP-based meat shop website (`Arham/`) and deploys it using a full DevOps workflow:

1. **Build Docker Image**
2. **Load Image into Minikube**
3. **Deploy Kubernetes (Deployment + Service + Ingress)**
4. **Package using Helm**
5. **Automated CI/CD via GitHub Actions**
6. **Access application in browser**

---

# 📁 Project Structure

```
mutton-shop/
│
├── Arham/                  # PHP source code
├── docker/                 # Dockerfile
│   └── Dockerfile
│
├── deploy/k8s/             # Raw Kubernetes YAMLs
│   ├── deployment.yaml
│   ├── service.yaml
│   └── ingress.yaml
│
├── charts/mutton-shop/     # Helm chart
│   ├── Chart.yaml
│   ├── values.yaml
│   └── templates/
│       ├── deployment.yaml
│       ├── service.yaml
│       └── ingress.yaml
│
├── .github/workflows/      # CI/CD pipelines
│   ├── ci.yml
│   └── cd.yml
│
└── docker-compose.yml
```

---

# 🐳 Docker Setup

### **1. Build Docker Image**

```
docker build -t mutton-shop-app -f docker/Dockerfile .
```

### **2. Run Locally**

```
docker run -d -p 8080:80 mutton-shop-app
```

Open browser:

```
http://localhost:8080
```

---

# ☸ Kubernetes Setup (Minikube)

### Start Minikube

```
minikube start
```

### Load image into Minikube

```
minikube image load mutton-shop-app:latest
```

### Apply Kubernetes Manifests

```
kubectl apply -f deploy/k8s/deployment.yaml
kubectl apply -f deploy/k8s/service.yaml
kubectl apply -f deploy/k8s/ingress.yaml
```

### Get Minikube IP

```
minikube ip
```

Visit:

```
http://<minikube-ip>:32080
```

---

# 🔧 Helm Deployment

### Install Helm Chart

```
helm install mutton charts/mutton-shop
```

### Upgrade deployment

```
helm upgrade mutton charts/mutton-shop
```

---

# 🔐 GitHub Secrets (Required for CI/CD)

| Secret Name          | Description               |
| -------------------- | ------------------------- |
| `DOCKERHUB_USERNAME` | Your DockerHub username   |
| `DOCKERHUB_TOKEN`    | DockerHub access token    |
| `KUBE_CONFIG_DATA`   | Base64-encoded kubeconfig |

### Generate kubeconfig

```
kubectl config view --raw > kubeconfig
```

### Encode to Base64 (PowerShell)

```
[Convert]::ToBase64String([IO.File]::ReadAllBytes("kubeconfig"))
```

Add to GitHub → Settings → Secrets → Actions.

---

# 🔁 GitHub Actions Pipelines

## CI (build + push image to Docker Hub)

Located at:

```
.github/workflows/ci.yml
```

## CD (deploy via Helm)

Located at:

```
.github/workflows/cd.yml
```

---

# 🧱 Architecture Diagram

```
                 ┌──────────────────┐
                 │   Developer       │
                 └───────┬──────────┘
                         │ git push
                         ▼
                ┌────────────────────┐
                │   GitHub Actions    │
                │ CI: Build + Push    │
                │ CD: Helm Deploy     │
                └─────────┬──────────┘
                          │ image pull
                          ▼
                ┌────────────────────┐
                │   Docker Hub        │
                └─────────┬──────────┘
                          │ helm deploy
                          ▼
                ┌────────────────────┐
                │ Kubernetes Cluster  │
                │ Deployment + SVC    │
                │ + Ingress           │
                └─────────┬──────────┘
                          │ traffic
                          ▼
                ┌────────────────────┐
                │   End User Browser  │
                │  (mutton shop UI)   │
                └────────────────────┘
```

---

# 🚀 Final Deployment URL (Local)

```
http://<minikube-ip>:32080
```

If using ingress:

```
http://muttonshop.local
```

---

# 🎯 Conclusion

You now have a **full production-ready DevOps pipeline**:

* Docker containerization
* Kubernetes deployment
* Helm chart packaging
* GitHub CI/CD automation
* Minikube local environment

This setup mirrors REAL DevOps practices used in industry.

---

If you want, I can also generate:

* CI YAML
* CD YAML
* Dockerfile improvements
* Helm chart upgrades
* A deployment pipeline diagram (PNG)

Just let me know! 🚀

