import { useState } from "react";
import heroImg from "./assets/hero.png";
import reactLogo from "./assets/react.svg";
import viteLogo from "./assets/vite.svg";
import "./App.css";

function App() {
    const [count, setCount] = useState(0);
    const [notes, setNotes] = useState([]);
    const [noteText, setNoteText] = useState("");

    const increment = () => {
        setCount(count + 1);
    };
    const decrement = () => {
        if (count > 0) {
            setCount((prev) => prev - 1);
        } else {
            alert("Счётчик меньше 0!!");
        }
    };

    const addNote = () => {
        if (noteText.trim() !== "") {
            setNotes([...notes, noteText]);
            setNoteText("");
        }
    };

    return (
        <>
            <div className="App">
                <h1>Счётчик: {count}</h1>
                <button onClick={increment}>+</button>
                <button onClick={decrement}>-</button>
            </div>
            <form
                onSubmit={(e) => {
                    e.preventDefault();
                    addNote();
                }}
            >
                <input
                    type="text"
                    value={noteText}
                    onChange={(e) => setNoteText(e.target.value)}
                    placeholder="Введите заметку"
                />
                <button type="submit">Добавить</button>
            </form>
            <ul>
                {notes.map((note, index) => (
                    <li key={index}>{note}</li>
                ))}
            </ul>
        </>
    );
}

export default App;
