
import React from "react";
import "./App.css";

class App extends React.Component {
    constructor() {
        super();
        this.state = {
            issues: [],
            issue: "",
            status: "Open"
        };
    }

    async componentDidMount() {
        const response = await fetch("API_URL");
        const data = await response.json();
        this.setState({ issues: data });
    }

    addIssue = (e) => {
        e.preventDefault();

        this.setState({
            issues: [...this.state.issues, {
                id: this.state.issues.length + 1,
                issue: this.state.issue,
                status: this.state.status
            }],
            issue: ""
        });
    };

    render() {
        return (
            <div>
                <h1>Issue Tracker</h1>

                <h2>Issue Details</h2>
                <table border="1">
                    <tr>
                        <th>ID</th>
                        <th>Issue</th>
                        <th>Status</th>
                    </tr>

                    {this.state.issues.map(item => (
                        <tr key={item.id}>
                            <td>{item.id}</td>
                            <td>{item.issue}</td>
                            <td>{item.status}</td>
                        </tr>
                    ))}
                </table>

                <h2>Add Issue</h2>
                <form onSubmit={this.addIssue}>
                    <input
                        value={this.state.issue}
                        onChange={e => this.setState({ issue: e.target.value })}
                        placeholder="Enter issue"
                    />

                    <select
                        value={this.state.status}
                        onChange={e => this.setState({ status: e.target.value })}
                    >
                        <option>Open</option>
                        <option>Closed</option>
                    </select>

                    <button type="submit">Add Issue</button>
                </form>
            </div>
        );
    }
}

export default App;
