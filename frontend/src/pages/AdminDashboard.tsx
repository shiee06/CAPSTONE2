import { useEffect, useState } from 'react'
import { api } from '../lib/api'

export function AdminDashboard() {
  const [stats, setStats] = useState<any>(null)
  const [error, setError] = useState<string | null>(null)

  useEffect(() => {
    api('/dashboard')
      .then(setStats)
      .catch(err => setError(err.message))
  }, [])

  return (
    <div className="container py-4">
      <h2 className="mb-3">Admin Dashboard</h2>
      {error && <div className="alert alert-danger">{error}</div>}
      {stats ? (
        <div className="row g-3">
          <div className="col-md-3"><div className="card"><div className="card-body"><div className="fw-bold">Raw Materials</div><div>{stats.raw_materials}</div></div></div></div>
          <div className="col-md-3"><div className="card"><div className="card-body"><div className="fw-bold">Finished Goods</div><div>{stats.finished_goods}</div></div></div></div>
          <div className="col-md-3"><div className="card"><div className="card-body"><div className="fw-bold">Orders Pending</div><div>{stats.orders_pending}</div></div></div></div>
          <div className="col-md-3"><div className="card"><div className="card-body"><div className="fw-bold">Orders In Production</div><div>{stats.orders_in_production}</div></div></div></div>
        </div>
      ) : (
        <div className="text-muted">Loading...</div>
      )}
    </div>
  )
}