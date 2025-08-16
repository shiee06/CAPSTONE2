export function CustomerDashboard() {
  return (
    <div className="container py-4">
      <h2 className="mb-3">Customer Portal</h2>
      <div className="row g-3">
        <div className="col-md-8">
          <div className="card">
            <div className="card-header">Products</div>
            <div className="card-body">
              <div className="alert alert-secondary">Product catalog placeholder. Browse and add to cart.</div>
            </div>
          </div>
        </div>
        <div className="col-md-4">
          <div className="card mb-3">
            <div className="card-header">My Orders</div>
            <div className="card-body">
              <div className="alert alert-secondary">Order tracking placeholder. Real-time status here.</div>
            </div>
          </div>
          <div className="card">
            <div className="card-header">Feedback</div>
            <div className="card-body">
              <div className="alert alert-secondary">Leave feedback and ratings.</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  )
}