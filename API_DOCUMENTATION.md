# 📚 Documentation API TodoList

## 🔐 Authentification

Tous les endpoints nécessitent une authentification avec un token **Sanctum**.

### Obtenir un token:
```bash
POST /api/login
Content-Type: application/json

{
    "email": "user@example.com",
    "password": "password"
}

Réponse:
{
    "token": "your-token-here"
}
```

**Utiliser le token dans les requêtes:**
```
Authorization: Bearer your-token-here
```

---

## 📝 Endpoints disponibles

### 1️⃣ **Récupérer toutes les tâches**
```
GET /api/todolists
```

**Réponse (200):**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "title": "Faire les courses",
            "description": "Aller à Carrefour",
            "is_completed": false,
            "user_id": 1,
            "created_at": "2024-01-15T10:30:00Z",
            "updated_at": "2024-01-15T10:30:00Z"
        }
    ],
    "message": "Tâches récupérées avec succès",
    "count": 1
}
```

---

### 2️⃣ **Créer une nouvelle tâche**
```
POST /api/todolists
Content-Type: application/json

{
    "title": "Faire les courses",
    "description": "Aller à Carrefour"  (optionnel)
}
```

**Réponse (201):**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "title": "Faire les courses",
        "description": "Aller à Carrefour",
        "is_completed": false,
        "user_id": 1,
        "created_at": "2024-01-15T10:30:00Z",
        "updated_at": "2024-01-15T10:30:00Z"
    },
    "message": "Tâche créée avec succès"
}
```

---

### 3️⃣ **Récupérer une tâche spécifique**
```
GET /api/todolists/{id}
```

**Exemple:** `GET /api/todolists/1`

**Réponse (200):**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "title": "Faire les courses",
        "description": "Aller à Carrefour",
        "is_completed": false,
        "user_id": 1,
        "created_at": "2024-01-15T10:30:00Z",
        "updated_at": "2024-01-15T10:30:00Z"
    },
    "message": "Tâche récupérée avec succès"
}
```

---

### 4️⃣ **Mettre à jour une tâche**
```
PUT /api/todolists/{id}
Content-Type: application/json

{
    "title": "Faire les courses chez Auchan",
    "description": "Nouveau magasin",
    "is_completed": true
}
```

**Exemple:** `PUT /api/todolists/1`

**Réponse (200):**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "title": "Faire les courses chez Auchan",
        "description": "Nouveau magasin",
        "is_completed": true,
        "user_id": 1,
        "created_at": "2024-01-15T10:30:00Z",
        "updated_at": "2024-01-15T11:00:00Z"
    },
    "message": "Tâche mise à jour avec succès"
}
```

---

### 5️⃣ **Supprimer une tâche**
```
DELETE /api/todolists/{id}
```

**Exemple:** `DELETE /api/todolists/1`

**Réponse (200):**
```json
{
    "success": true,
    "message": "Tâche 'Faire les courses' supprimée avec succès"
}
```

---

### 6️⃣ **Basculer le statut complété/non-complété**
```
PATCH /api/todolists/{id}/toggle
```

**Exemple:** `PATCH /api/todolists/1`

**Réponse (200):**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "title": "Faire les courses",
        "description": "Aller à Carrefour",
        "is_completed": true,
        "user_id": 1,
        "created_at": "2024-01-15T10:30:00Z",
        "updated_at": "2024-01-15T11:05:00Z"
    },
    "message": "Tâche marquée comme complétée"
}
```

---

### 7️⃣ **Récupérer les statistiques**
```
GET /api/todolists/stats/all
```

**Réponse (200):**
```json
{
    "success": true,
    "data": {
        "total_todos": 5,
        "completed_todos": 2,
        "pending_todos": 3,
        "completion_percentage": "40%"
    },
    "message": "Statistiques récupérées"
}
```

---

## ⚠️ Codes d'erreur

| Code | Signification | Exemple |
|------|---------------|---------|
| 200 | Succès | GET /api/todolists |
| 201 | Créé | POST /api/todolists |
| 400 | Données invalides | Titre manquant |
| 401 | Non authentifié | Token expiré |
| 403 | Accès refusé | Tâche d'un autre user |
| 404 | Non trouvé | ID inexistant |
| 422 | Validation échouée | Données invalides |
| 500 | Erreur serveur | Bug du serveur |

---

## 🧪 Tester avec cURL

```bash
# Créer une tâche
curl -X POST http://localhost:8000/api/todolists \
  -H "Authorization: Bearer your-token-here" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Faire les courses",
    "description": "Aller à Carrefour"
  }'

# Récupérer toutes les tâches
curl -X GET http://localhost:8000/api/todolists \
  -H "Authorization: Bearer your-token-here"

# Mettre à jour une tâche
curl -X PUT http://localhost:8000/api/todolists/1 \
  -H "Authorization: Bearer your-token-here" \
  -H "Content-Type: application/json" \
  -d '{"is_completed": true}'

# Supprimer une tâche
curl -X DELETE http://localhost:8000/api/todolists/1 \
  -H "Authorization: Bearer your-token-here"
```

---

## 🔑 Avec Postman

1. Créer une nouvelle collection "TodoList API"
2. Aller dans "Authorization" → Bearer Token
3. Entrer votre token
4. Créer les requêtes pour chaque endpoint

---
