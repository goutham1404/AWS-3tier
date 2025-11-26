# 🌐 3-Tier Scalable Web Application on AWS (with Load Balancer & Auto Scaling)


A **highly available**, **fault-tolerant**, and **scalable** 3-tier architecture deployed on **Amazon Web Services (AWS)**.  
This design separates the **Web Tier**, **Application Tier**, and **Database Tier**, ensuring better performance, maintainability, and security.

---

## 🏗️ Architecture Diagram

![](/img/aws-3-tier-arch.png)

---

## 🧱 Architecture Overview

The system is divided into three main tiers:

### 1. **Web Tier (Presentation Layer)**
- Hosts static and dynamic content.
- Deployed in **public subnets** within multiple **Availability Zones**.
- Managed by an **Auto Scaling Group** for high availability.
- Traffic is distributed using an **Application Load Balancer (ALB)**.
- Common components: **Nginx**, **Apache**, or **Amazon EC2** web servers.

### 2. **Application Tier (Logic Layer)**
- Contains the application’s business logic.
- Deployed in **private subnets** for security.
- Communicates with the Web Tier through internal load balancers.
- Scales automatically using **Auto Scaling Groups**.
- Common components: **Node.js**, **Python Flask/Django**, **PHP**, or **Java** application servers.

### 3. **Database Tier (Data Layer)**
- Uses **Amazon RDS (MySQL)** for relational data storage.
- Deployed in **private subnets** with **Multi-AZ** configuration for high availability.
- Includes a **read replica or backup instance** for disaster recovery.
- Accessible only by the Application Tier.

---

## ☁️ AWS Services Used

| AWS Service | Purpose |
|--------------|----------|
| **Amazon VPC** | Isolates and secures network components |
| **EC2 Instances** | Hosts web and app servers |
| **Application Load Balancer (ALB)** | Distributes incoming traffic evenly |
| **Auto Scaling Group (ASG)** | Automatically adjusts instance count based on load |
| **Amazon RDS (MySQL)** | Managed relational database for persistence |
| **Subnets (Public/Private)** | Network segregation by tier |
| **Security Groups** | Layered access control |
| **NAT Gateway** | Allows private instances to access the internet securely |
| **CloudWatch** | Monitoring and alerting for system performance |
| **IAM Roles** | Manages secure access permissions for AWS resources |

---

## 🧩 Technology Stack

- **Frontend:** HTML, CSS, JavaScript  
- **Backend:** PHP / Python / Node.js  
- **Web Server:** Nginx or Apache  
- **Database:** MySQL (Amazon RDS)  
- **Infrastructure:** AWS (VPC, EC2, ALB, ASG, RDS)

---

## 🚀 Deployment Workflow

1. **Create a VPC**
   - Define public and private subnets across two Availability Zones.
   - Attach Internet Gateway for public access.
   - Configure NAT Gateway for private subnets.

2. **Launch EC2 Instances**
   - Web Tier: Public subnets (with ALB and security groups allowing HTTP/HTTPS).  
   - App Tier: Private subnets (communicates only with the Web Tier).  

3. **Configure Auto Scaling**
   - Create Launch Templates for both Web and App tiers.
   - Set minimum, maximum, and desired capacity values.

4. **Setup Application Load Balancer**
   - Route public traffic to Web Tier EC2 instances.
   - Route internal traffic to App Tier instances.

5. **Deploy RDS (MySQL)**
   - Launch a Multi-AZ RDS instance in private subnets.
   - Configure database parameters and credentials.

6. **Security Configuration**
   - Restrict database access only from App Tier Security Groups.
   - Enable IAM roles for EC2 and RDS for secure access management.

7. **Monitoring & Scaling**
   - Configure CloudWatch alarms for CPU, memory, and request count.
   - Enable Auto Scaling policies to handle load automatically.

---

## 🔒 Security Best Practices

- Use **private subnets** for App and Database tiers.  
- Enable **SSL/TLS** via **AWS Certificate Manager**.  
- Implement **IAM roles and policies** instead of hardcoding credentials.  
- Configure **CloudTrail** for auditing and **CloudWatch Logs** for monitoring.  
- Use **Security Groups** and **NACLs** for multi-layered protection.  

---

## 📈 Scalability and Fault Tolerance

- **Horizontal Scaling**: Auto Scaling Group adjusts EC2 instances based on demand.  
- **High Availability**: Multi-AZ setup for EC2 and RDS ensures uptime.  
- **Elastic Load Balancing**: ALB distributes traffic evenly across multiple AZs.  
- **Disaster Recovery**: RDS backup and read replicas for redundancy.

---

## 🧪 Testing & Validation

1. Simulate load using **Apache JMeter** or **Locust**.
2. Validate auto-scaling triggers under traffic spikes.
3. Check failover between AZs for RDS and EC2 instances.
4. Verify end-to-end connectivity through the ALB DNS.

---

## 📜 License

This project is licensed under the **MIT License**.  
You are free to use and modify it for learning or deployment purposes.

---

## 👨‍💻 Author

**Saurabh Korde**  
📧 [kordesaurabh0@gmail.com]  
🌐 [www.linkedin.com/in/saurabh-korde-21b422281]

---


![](/img/1.png)

![](/img/2.png)

![](/img/3.png)

![](/img/4.png)

![](/img/5.png)

![](/img/6.png)

![](/img/7.png)

![](/img/8.png)
---
