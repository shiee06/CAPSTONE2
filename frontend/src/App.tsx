import { BrowserRouter, Routes, Route, Navigate } from 'react-router-dom'
import './App.css'
import { AdminDashboard } from './pages/AdminDashboard'
import { CustomerDashboard } from './pages/CustomerDashboard'
import { Login } from './pages/Login'

function App() {
  return (
    <BrowserRouter>
      <Routes>
        <Route path="/login" element={<Login />} />
        <Route path="/admin" element={<AdminDashboard />} />
        <Route path="/customer" element={<CustomerDashboard />} />
        <Route path="*" element={<Navigate to="/login" replace />} />
      </Routes>
    </BrowserRouter>
  )
}

export default App
